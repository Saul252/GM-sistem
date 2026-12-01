<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cualquier error de MySQL lanza excepción (necesario para que el rollback funcione)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$base_path = $_SERVER['DOCUMENT_ROOT'] . '/cfsistem';
require_once $base_path . '/includes/auth.php';
require_once $base_path . '/config/conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
    exit;
}

$id_traspaso_id = intval($_POST['id_traspaso_id'] ?? 0);
if ($id_traspaso_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID de traspaso masivo inválido.']);
    exit;
}

$conexion->begin_transaction();

$etapa = 'inicio';   // para saber en qué paso falló
$advertencias = [];  // devoluciones que usaron el lote de respaldo

try {
    // 1. Movimientos del traspaso (bloqueados)
    $etapa = 'buscar el traspaso';
    $stmtMasivo = $conexion->prepare("
        SELECT movimiento_id, codigo_traspaso, estado
        FROM traspaso_masivo
        WHERE id_traspaso_id = ?
        FOR UPDATE
    ");
    $stmtMasivo->bind_param("i", $id_traspaso_id);
    $stmtMasivo->execute();
    $filas = $stmtMasivo->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtMasivo->close();

    if (empty($filas)) {
        throw new Exception("No existe el traspaso masivo con ID $id_traspaso_id.");
    }

    $codigo = $filas[0]['codigo_traspaso'];
    $movimientos = [];
    foreach ($filas as $f) {
        if ($f['estado'] !== 'cancelado') {
            $movimientos[] = (int) $f['movimiento_id'];
        }
    }

    if (empty($movimientos)) {
        throw new Exception("El traspaso $codigo ya estaba cancelado.");
    }

    // Sentencias reutilizables
    $stmtMov = $conexion->prepare("
        SELECT id, producto_id, cantidad, almacen_origen_id, tipo, usuario_recibe_id, referencia_id
        FROM movimientos WHERE id = ? FOR UPDATE");
    $stmtInv = $conexion->prepare("
        UPDATE inventario SET stock = stock + ? WHERE producto_id = ? AND almacen_id = ?");
    $stmtLoteOrig = $conexion->prepare("
        SELECT id FROM lotes_stock
        WHERE id = ? AND producto_id = ? AND almacen_id = ? FOR UPDATE");
    // Respaldo 1: último lote agotado
    $stmtLoteAgotado = $conexion->prepare("
        SELECT id FROM lotes_stock
        WHERE producto_id = ? AND almacen_id = ? AND estado_lote = 'agotado'
        ORDER BY fecha_ingreso DESC, id DESC LIMIT 1 FOR UPDATE");
    // Respaldo 2: último lote de cualquier estado
    $stmtLoteUltimo = $conexion->prepare("
        SELECT id FROM lotes_stock
        WHERE producto_id = ? AND almacen_id = ?
        ORDER BY fecha_ingreso DESC, id DESC LIMIT 1 FOR UPDATE");
    $stmtLoteUp = $conexion->prepare("
        UPDATE lotes_stock
        SET cantidad_actual = cantidad_actual + ?,
            estado_lote = IF(estado_lote = 'agotado', 'activo', estado_lote)
        WHERE id = ?");
    $stmtDel = $conexion->prepare("DELETE FROM movimientos WHERE id = ?");

    $cancelados = 0;

    // 2. Revertir cada movimiento
    foreach ($movimientos as $movimiento_id) {
        $ctx = "Movimiento $movimiento_id";

        try {
            // A. Leer y validar el movimiento
            $etapa = 'leer el movimiento';
            $stmtMov->bind_param("i", $movimiento_id);
            $stmtMov->execute();
            $mov = $stmtMov->get_result()->fetch_assoc();

            if (!$mov) {
                throw new Exception("el movimiento no existe en la tabla movimientos.");
            }

            $producto_id = (int) $mov['producto_id'];
            $origen_id = (int) $mov['almacen_origen_id'];
            $cantidad = (float) $mov['cantidad'];
            $ctx = "Movimiento $movimiento_id (producto ID $producto_id)";

            if ($mov['tipo'] !== 'traspaso') {
                throw new Exception("no es de tipo traspaso.");
            }
            if (!empty($mov['usuario_recibe_id'])) {
                throw new Exception("ya fue recibido en destino, no se puede cancelar.");
            }
            if ($cantidad <= 0) {
                throw new Exception("tiene una cantidad inválida ($cantidad).");
            }

            // B. Devolver stock global al origen
            $etapa = 'devolver el inventario';
            $stmtInv->bind_param("dii", $cantidad, $producto_id, $origen_id);
            $stmtInv->execute();
            if ($stmtInv->affected_rows === 0) {
                throw new Exception("no existe registro en inventario para el almacén origen ID $origen_id.");
            }

            // C. Devolver al lote
            $etapa = 'devolver al lote';
            $lote_destino = 0;
            $lote_ref = (int) ($mov['referencia_id'] ?? 0);

            // C.1 Lote original (debe existir y corresponder al producto/almacén)
            if ($lote_ref > 0) {
                $stmtLoteOrig->bind_param("iii", $lote_ref, $producto_id, $origen_id);
                $stmtLoteOrig->execute();
                if ($stmtLoteOrig->get_result()->fetch_assoc()) {
                    $lote_destino = $lote_ref;
                }
            }

            // C.2 Respaldo: último lote agotado, y si no hay, el último lote existente
            if ($lote_destino === 0) {
                $stmtLoteAgotado->bind_param("ii", $producto_id, $origen_id);
                $stmtLoteAgotado->execute();
                $r = $stmtLoteAgotado->get_result()->fetch_assoc();

                if (!$r) {
                    $stmtLoteUltimo->bind_param("ii", $producto_id, $origen_id);
                    $stmtLoteUltimo->execute();
                    $r = $stmtLoteUltimo->get_result()->fetch_assoc();
                }

                if (!$r) {
                    throw new Exception(
                        "no hay ningún lote del producto en el almacén origen ID $origen_id " .
                        "para devolver el material (lote original: " . ($lote_ref ?: 'sin lote') . ")."
                    );
                }

                $lote_destino = (int) $r['id'];
                $advertencias[] = "$ctx: el lote original " . ($lote_ref ?: '(sin lote)') .
                    " no era válido; se devolvió al lote ID $lote_destino.";
            }

            $stmtLoteUp->bind_param("di", $cantidad, $lote_destino);
            $stmtLoteUp->execute();
            if ($stmtLoteUp->affected_rows === 0) {
                throw new Exception("no se pudo actualizar el lote ID $lote_destino.");
            }

            // D. Eliminar el movimiento
            $etapa = 'eliminar el movimiento';
            $stmtDel->bind_param("i", $movimiento_id);
            $stmtDel->execute();

            $cancelados++;

        } catch (Throwable $e) {
            // Añade el movimiento y la etapa al mensaje y re-lanza
            throw new Exception("$ctx — falló al $etapa: " . $e->getMessage());
        }
    }

    // 3. Marcar el traspaso como cancelado
    $etapa = 'actualizar traspaso_masivo';
    $stmtUp = $conexion->prepare("UPDATE traspaso_masivo SET estado = 'cancelado' WHERE id_traspaso_id = ?");
    $stmtUp->bind_param("i", $id_traspaso_id);
    $stmtUp->execute();

    $conexion->commit();

    echo json_encode([
        'status' => 'success',
        'message' => "Traspaso $codigo cancelado. Se revirtieron $cancelados movimiento(s).",
        'advertencias' => $advertencias
    ]);

} catch (Throwable $e) {
    $conexion->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => "No se canceló nada. " . $e->getMessage()
    ]);
}
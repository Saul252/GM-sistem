<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔑 Hace que cualquier error de MySQL lance excepción (necesario para el rollback)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$base_path = $_SERVER['DOCUMENT_ROOT'] . '/cfsistem';
require_once $base_path . '/includes/auth.php';
require_once $base_path . '/config/conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
    exit;
}

// Se recibe JSON: { almacen_origen_id, almacen_destino_id, observaciones, productos: [{producto_id, cantidad, lote_id}] }
$input = json_decode(file_get_contents('php://input'), true);
$origen_id = (int) ($_POST['almacen_origen_id'] ?? 0);
$destino_id = (int) ($_POST['almacen_destino_id'] ?? 0);
$obs = $_POST['observaciones'] ?? '';
$productos = json_decode($_POST['productos'] ?? '[]', true);
$usuario_id = (int) ($_SESSION['usuario_id'] ?? 1);

if (!$origen_id || !$destino_id || !is_array($productos) || count($productos) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Datos incompletos para el traspaso.']);
    exit;
}

if ($origen_id === $destino_id) {
    echo json_encode(['status' => 'error', 'message' => 'El origen y el destino no pueden ser iguales.']);
    exit;
}

$conexion->begin_transaction();

try {
    // =========================================
    // 1. Folio único para TODO el traspaso (se calcula una sola vez)
    //    FOR UPDATE evita que dos usuarios obtengan el mismo folio
    // =========================================
    $resMax = $conexion->query("SELECT COALESCE(MAX(id_traspaso_id), 0) + 1 AS siguiente FROM traspaso_masivo FOR UPDATE");
    $id_traspaso_id = (int) $resMax->fetch_assoc()['siguiente'];
    $codigo_traspaso = sprintf('U%d-A%d-%05d', $usuario_id, $origen_id, $id_traspaso_id);

    // Sentencias preparadas (se reutilizan en el ciclo)
    $stmtStock = $conexion->prepare("SELECT stock FROM inventario WHERE producto_id = ? AND almacen_id = ? FOR UPDATE");
    $stmtOut = $conexion->prepare("UPDATE inventario SET stock = stock - ? WHERE producto_id = ? AND almacen_id = ?");
    $stmtUpLote = $conexion->prepare("UPDATE lotes_stock SET cantidad_actual = ?, estado_lote = ? WHERE id = ?");
    $stmtMov = $conexion->prepare("INSERT INTO movimientos 
        (producto_id, tipo, cantidad, almacen_origen_id, almacen_destino_id, usuario_registra_id, usuario_envia_id, observaciones, referencia_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtTM = $conexion->prepare("INSERT INTO traspaso_masivo 
        (movimiento_id, fecha, estado, id_traspaso_id, codigo_traspaso)
        VALUES (?, ?, ?, ?, ?)");

    $tipo_mov = 'traspaso';
    $estado = 'pendiente';
    $fecha = date('Y-m-d H:i:s');
    $movimientos_ids = [];

    foreach ($productos as $i => $p) {
        $producto_id = (int) ($p['producto_id'] ?? 0);
        $cantidad = (float) ($p['cantidad'] ?? 0);
        $lote = $p['lote_id'] ?? '';
        $loteId = ($lote !== '' && $lote !== null) ? (int) $lote : null;

        if ($producto_id <= 0 || $cantidad <= 0) {
            throw new Exception("Datos inválidos en el producto #" . ($i + 1) . ".");
        }

        // 2. Verificar stock en origen
        $stmtStock->bind_param("ii", $producto_id, $origen_id);
        $stmtStock->execute();
        $resStock = $stmtStock->get_result()->fetch_assoc();

        if (!$resStock || $resStock['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente en el almacén de origen (producto ID $producto_id).");
        }

        // 3. Restar stock del origen
        $stmtOut->bind_param("dii", $cantidad, $producto_id, $origen_id);
        $stmtOut->execute();

        // 4. Descontar de lotes_stock (lote específico o PEPS)
        if ($loteId !== null) {
            $stmtL = $conexion->prepare("SELECT id, cantidad_actual FROM lotes_stock
                WHERE id = ? AND producto_id = ? AND almacen_id = ? AND cantidad_actual > 0
                FOR UPDATE");
            $stmtL->bind_param("iii", $loteId, $producto_id, $origen_id);
        } else {
            $stmtL = $conexion->prepare("SELECT id, cantidad_actual FROM lotes_stock
                WHERE producto_id = ? AND almacen_id = ? AND cantidad_actual > 0 AND estado_lote = 'activo'
                ORDER BY fecha_ingreso ASC, id ASC
                FOR UPDATE");
            $stmtL->bind_param("ii", $producto_id, $origen_id);
        }
        $stmtL->execute();
        $resLotes = $stmtL->get_result();

        $porRestar = $cantidad;

        while ($l = $resLotes->fetch_assoc()) {
            if ($porRestar <= 0)
                break;

            $idLote = (int) $l['id'];
            $actual = (float) $l['cantidad_actual'];

            $aQuitar = ($actual <= $porRestar) ? $actual : $porRestar;
            $nuevoStock = $actual - $aQuitar;
            $nuevoEstado = ($nuevoStock <= 0) ? 'agotado' : 'activo';

            $stmtUpLote->bind_param("dsi", $nuevoStock, $nuevoEstado, $idLote);
            $stmtUpLote->execute();

            $porRestar -= $aQuitar;
        }
        $stmtL->close();

        if ($porRestar > 0) {
            throw new Exception("Stock insuficiente en lotes del almacén origen (producto ID $producto_id).");
        }

        // 5. Registrar movimiento
        $stmtMov->bind_param(
            "isdiiiisi",
            $producto_id,
            $tipo_mov,
            $cantidad,
            $origen_id,
            $destino_id,
            $usuario_id,
            $usuario_id,
            $obs,
            $loteId
        );
        $stmtMov->execute();
        $movimiento_id = $conexion->insert_id;
        $movimientos_ids[] = $movimiento_id;

        // 6. Fila en traspaso_masivo con el folio compartido
        $stmtTM->bind_param("issis", $movimiento_id, $fecha, $estado, $id_traspaso_id, $codigo_traspaso);
        $stmtTM->execute();
    }

    // ✅ Todo salió bien: se guarda
    $conexion->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Envío registrado. Pendiente de recepción en destino.',
        'movimientos_ids' => $movimientos_ids,
        'id_traspaso_id' => $id_traspaso_id,
        'codigo_traspaso' => $codigo_traspaso
    ]);

} catch (Throwable $e) {
    // ❌ Algo falló: no se guarda nada
    $conexion->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../models/movimientosModel.php';

protegerPagina('movimientos'); // o quítalo si será público con token

$modelo = new MovimientoModel($conexion);

// 🔹 Limpiar salida SIEMPRE
while (ob_get_level())
    ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

$usuario_id = $_SESSION['usuario_id'] ?? 0;
$rol_id = $_SESSION['rol_id'] ?? 0;

try {

    switch ($action) {

        /**
         * =========================================
         * 🔹 RESUMEN (ARRIBOS + ENVÍOS)
         * =========================================
         * URL:
         * /api/movimientosApiController.php?action=resumen&almacen_id=1
         */
        case 'resumen':

            $almacen_id = intval($_GET['almacen_id'] ?? 0);
            $id_almacen_origen = intval($_GET['id_almacen_origen'] ?? 0);
            $fecha_inicio = $_GET['fecha_inicio'] ?? null;
            $fecha_fin = $_GET['fecha_fin'] ?? null;

            $resultado = $modelo->obtenerMovimientosPorRol(
                $usuario_id,
                $rol_id,
                $almacen_id,
                $id_almacen_origen,
                $fecha_inicio,
                $fecha_fin
            );

            if ($resultado['status']) {
                echo json_encode($resultado['data']);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['msg']
                ]);
            }

            break;
        case 'traspasar':

            // 🔹 Datos POST
            $producto_id = $_POST['producto_id'] ?? 0;
            $origen_id = $_POST['almacen_origen_id'] ?? 0;
            $destino_id = $_POST['almacen_destino_id'] ?? 0;
            $cantidad = $_POST['cantidad'] ?? 0;
            $obs = $_POST['observaciones'] ?? '';
            $usuario_id = $_SESSION['usuario_id'] ?? 0;

            // 🔹 Validación
            if (!$producto_id || !$origen_id || !$destino_id || $cantidad <= 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Datos incompletos para el traspaso'
                ]);
                break;
            }

            if ($origen_id == $destino_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Origen y destino no pueden ser iguales'
                ]);
                break;
            }

            // 🔹 Llamar al modelo
            $resultado = $modelo->registrarTraspaso(
                $producto_id,
                $origen_id,
                $destino_id,
                $cantidad,
                $usuario_id,
                $obs
            );

            // 🔹 Respuesta
            if ($resultado['status']) {
                echo json_encode([
                    'status' => 'success',
                    'message' => $resultado['msg']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['msg']
                ]);
            }

            break;


        /**
         * =========================================
         * 🔹 FUTURO: DETALLE DE MOVIMIENTO
         * =========================================
         */
        case 'detalle':
            echo json_encode([
                'status' => 'error',
                'message' => 'Endpoint no implementado aún'
            ]);
            break;

        case 'recibirTraspaso':

            // 🔹 Validar método POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Método no permitido'
                ]);
                exit;
            }

            $movimiento_id = $_POST['id'] ?? 0;

            if (!$movimiento_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID de movimiento requerido'
                ]);
                exit;
            }

            // 🔹 Ejecutar lógica en el modelo
            $resultado = $modelo->recibirTraspaso(
                intval($movimiento_id),
                intval($usuario_id),
                intval($rol_id),

            );

            // 🔹 Respuesta JSON estándar
            if ($resultado['status']) {
                echo json_encode([
                    'status' => 'success',
                    'message' => $resultado['message']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['message']
                ]);
            }

            break;

        case 'recibirTraspasoMasivo':

            // 🔹 Validar método POST
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Método no permitido'
                ]);
                exit;
            }

            // 🔹 Aceptar id_traspaso_id o codigo_traspaso
            $id_traspaso_id = isset($_POST['id_traspaso_id']) ? intval($_POST['id_traspaso_id']) : 0;
            $codigo_traspaso = trim($_POST['codigo_traspaso'] ?? '');

            if ($id_traspaso_id <= 0 && $codigo_traspaso === '') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID o código de traspaso masivo requerido'
                ]);
                exit;
            }

            // 🔹 Ejecutar lógica en el modelo
            $resultado = $modelo->recibirTraspasoMasivo(
                $id_traspaso_id,

                intval($usuario_id),
                intval($rol_id)
            );

            // 🔹 Respuesta JSON estándar
            if ($resultado['status']) {
                echo json_encode([
                    'status' => 'success',
                    'message' => $resultado['message']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['message']
                ]);
            }

            break;
        case 'obtenerReporteTraspasoMasivo':

            $id_traspaso_id = $_GET['id_traspaso_id']
                ?? ($_GET['id_traspaso']
                    ?? ($_GET['id'] ?? 0));

            if (!$id_traspaso_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID de traspaso requerido'
                ]);
                exit;
            }

            $resultado = $modelo->obtenerReporteTraspasoMasivo(
                intval($id_traspaso_id)
            );

            if ($resultado['status']) {
                echo json_encode([
                    'status' => 'success',
                    'id_traspaso_id' => $resultado['id_traspaso_id'],
                    'codigo_traspaso' => $resultado['codigo_traspaso'],
                    'total_registros' => $resultado['total_registros'],
                    'data' => $resultado['data']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['message']
                ]);
            }

            break;
        case 'obtenerReporteLotesPorReferencia':

            // 🔹 Validar método POST


            $movimiento_id = $_GET['movimiento_id'] ?? ($_GET['id'] ?? 0);

            if (!$movimiento_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID de referencia requerido'
                ]);
                exit;
            }

            // 🔹 Ejecutar lógica en el modelo
            $resultado = $modelo->obtenerReporteLotesPorReferencia(
                intval($movimiento_id)
            );

            // 🔹 Respuesta JSON estándar
            if ($resultado['status']) {
                echo json_encode([
                    'status' => 'success',
                    'total_registros' => $resultado['total_registros'],
                    'data' => $resultado['data']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['message']
                ]);
            }

            break;
        /**
         * =========================================
         * 🔹 DEFAULT
         * =========================================
         */
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'Acción no válida'
            ]);
            break;
    }

} catch (Exception $e) {

    error_log("API Movimientos ERROR: " . $e->getMessage());

    echo json_encode([
        'status' => 'error',
        'message' => 'Error interno del servidor'
    ]);
}


exit;
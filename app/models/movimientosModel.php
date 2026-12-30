<?php

date_default_timezone_set('America/Mexico_City');
// El controlador ya definió $almacen_usuario y $conexion

class MovimientoModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Obtiene el historial basándose en la presencia de usuario_recibe_id para determinar el estado
     */
    public function obtenerHistorial($filtros, $almacen_usuario_sesion)
    {
        $periodo = $filtros['periodo'] ?? 'hoy';
        $tipo = $filtros['tipo'] ?? '';
        $f_inicio_user = $filtros['f_inicio'] ?? '';
        $f_fin_user = $filtros['f_fin'] ?? '';

        $almacen_filtro = intval($filtros['almacen_id'] ?? 0);
        $target_almacen = ($almacen_usuario_sesion > 0) ? $almacen_usuario_sesion : $almacen_filtro;

        $hoy = date('Y-m-d');
        $inicio = $hoy;
        $fin = $hoy;

        if ($periodo !== 'personalizado') {
            switch ($periodo) {
                case 'ayer':
                    $inicio = date('Y-m-d', strtotime('-1 day'));
                    $fin = $inicio;
                    break;
                case 'semana':
                    $inicio = date('Y-m-d', strtotime('-7 days'));
                    break;
                case 'mes':
                    $inicio = date('Y-m-01');
                    break;
            }
        } else {
            $inicio = !empty($f_inicio_user) ? $f_inicio_user : $hoy;
            $fin = !empty($f_fin_user) ? $f_fin_user : $hoy;
        }

        $where = "WHERE DATE(m.fecha) BETWEEN '$inicio' AND '$fin'";

        if (!empty($tipo)) {
            $where .= " AND m.tipo = '" . $this->db->real_escape_string($tipo) . "'";
        }

        if ($target_almacen > 0) {
            $where .= " AND (m.almacen_origen_id = $target_almacen OR m.almacen_destino_id = $target_almacen)";
        }

        // Consulta usando tus nombres de columna actuales
        $sql = "SELECT 
                    m.*, 
                    p.nombre as prod_nombre, p.sku, p.factor_conversion, p.unidad_reporte,p.unidad_medida,
                    a1.nombre as origen_nombre, a2.nombre as destino_nombre, 
                    u1.nombre as usuario_nombre, u3.nombre as usuario_recibe_nombre
                FROM movimientos m 
                INNER JOIN productos p ON m.producto_id = p.id
                LEFT JOIN almacenes a1 ON m.almacen_origen_id = a1.id
                LEFT JOIN almacenes a2 ON m.almacen_destino_id = a2.id
                LEFT JOIN usuarios u1 ON m.usuario_registra_id = u1.id
                LEFT JOIN usuarios u3 ON m.usuario_recibe_id = u3.id
                $where 
                ORDER BY m.fecha DESC";

        $resultado = $this->db->query($sql);
        $data = [];

        $config_estilos = [
            'entrada' => ['color' => 'success', 'label' => 'Entrada'],
            'salida' => ['color' => 'danger', 'label' => 'Salida'],
            'traspaso' => ['color' => 'primary', 'label' => 'Traspaso'],
            'ajuste' => ['color' => 'warning', 'label' => 'Ajuste']
        ];

        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $tipo_key = strtolower($row['tipo']);

                // LÓGICA SIN TABLA MODIFICADA:
                // Si el tipo es traspaso y usuario_recibe_id es nulo/vacío, está pendiente.
                $es_traspaso = ($tipo_key === 'traspaso');
                $esta_pendiente = ($es_traspaso && (empty($row['usuario_recibe_id']) || $row['usuario_recibe_id'] == 0));

                $color = $config_estilos[$tipo_key]['color'] ?? 'secondary';
                $label = $config_estilos[$tipo_key]['label'] ?? $row['tipo'];

                if ($esta_pendiente) {
                    $color = 'info';
                    $label = 'Traspaso (En tránsito)';
                }

                $data[] = [
                    'id' => $row['id'],
                    'fecha_format' => date('d/m/Y H:i', strtotime($row['fecha'])),
                    'producto' => $row['prod_nombre'],
                    'sku' => $row['sku'],
                    'tipo' => $label,
                    'color' => $color,
                    'es_pendiente' => $esta_pendiente,
                    'cantidad' => $row['cantidad'],
                    'factor_conversion' => $row['factor_conversion'] ?? 1,
                    'unidad_reporte' => $row['unidad_reporte'] ?? 'PZA',
                    'unidad_medida' => $row['unidad_medida'] ?? 'PZA',
                    'origen' => $row['origen_nombre'] ?? '---',
                    'destino' => $row['destino_nombre'] ?? '---',
                    'almacen_origen_id' => $row['almacen_origen_id'],
                    'almacen_destino_id' => $row['almacen_destino_id'],
                    'u_reg' => $row['usuario_nombre'] ?? 'Sist.',
                    'u_rec' => $row['usuario_recibe_nombre'] ?? '---',
                    'obs' => $row['observaciones'] ?? ''
                ];
            }
        }
        return $data;
    }

    /**
     * Procesa la aceptación usando el campo usuario_recibe_id como bandera de "completado"
     */
    public function confirmarRecepcionTraspaso($idMovimiento, $idUsuario)
    {
        $this->db->begin_transaction();

        try {
            // 1. Validar que el movimiento existe y NO tiene receptor aún
            $sqlMov = "SELECT producto_id, almacen_destino_id, cantidad, usuario_recibe_id 
                       FROM movimientos WHERE id = $idMovimiento FOR UPDATE";
            $resMov = $this->db->query($sqlMov);
            $mov = $resMov->fetch_assoc();

            if (!$mov) {
                throw new Exception("El movimiento no existe.");
            }
            if (!empty($mov['usuario_recibe_id']) && $mov['usuario_recibe_id'] > 0) {
                throw new Exception("Este traspaso ya fue recibido anteriormente.");
            }

            $producto_id = $mov['producto_id'];
            $almacen_id = $mov['almacen_destino_id'];
            $cantidad = $mov['cantidad'];

            // 2. Actualizar stock en el almacén destino
            // Usamos tu lógica de ON DUPLICATE KEY para asegurar que el registro exista
            $sqlStock = "INSERT INTO stock_almacen (producto_id, almacen_id, cantidad) 
                         VALUES ($producto_id, $almacen_id, $cantidad) 
                         ON DUPLICATE KEY UPDATE cantidad = cantidad + $cantidad";

            if (!$this->db->query($sqlStock)) {
                throw new Exception("Error al actualizar el inventario de destino.");
            }

            // 3. Registrar quién recibe y cuándo (esto "cierra" el movimiento según nuestra lógica)
            $ahora = date('Y-m-d H:i:s');
            $sqlUpdate = "UPDATE movimientos SET 
                            usuario_recibe_id = $idUsuario,
                            fecha_recepcion = '$ahora' 
                          WHERE id = $idMovimiento";

            if (!$this->db->query($sqlUpdate)) {
                throw new Exception("Error al registrar la recepción del movimiento.");
            }

            $this->db->commit();
            return ['success' => true];

        } catch (Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    public function obtenerIdMovimientoPorVenta($venta_id)
    {
        $ids = []; // Array para almacenar los movimientos

        $sql = "SELECT m.id 
            FROM movimientos m 
            INNER JOIN ventas v ON m.referencia_id = v.id 
            WHERE v.id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $venta_id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        // Recorremos todos los resultados, no solo el primero
        while ($fila = $resultado->fetch_assoc()) {
            $ids[] = $fila['id'];
        }

        return $ids; // Ahora regresa un array, ej: [45, 46, 47]
    }
    public function obtenerMovimientosPorRol($usuario_id, $rol_id, $almacen_id = null, $id_almacen_origen = null, $fecha_inicio = null, $fecha_fin = null)
    {
        try {

            $response = [
                'arribos' => [],
                'envios' => []
            ];

            // 🔥 ADMIN = almacen_id 0
            $esAdmin = (intval($almacen_id) === 0);

            // 🔥 SI NO ES ADMIN Y NO TIENE ALMACÉN
            if (!$esAdmin && !$almacen_id) {
                return [
                    'status' => true,
                    'data' => $response
                ];
            }

            $id_almacen = intval($almacen_id);

            // =====================================================
            // 🔹 FECHAS POR DEFECTO = MES ACTUAL
            // =====================================================
            $hoy = new DateTime();

            // Si no viene inicio → primer día del mes actual
            if (empty($fecha_inicio)) {
                $fecha_inicio = $hoy->format('Y-m-01');
            }

            // Si no viene fin → último día del mes actual
            if (empty($fecha_fin)) {
                $fecha_fin = $hoy->format('Y-m-t');
            }

            // Validar formato
            $fi = DateTime::createFromFormat('Y-m-d', $fecha_inicio);
            $ff = DateTime::createFromFormat('Y-m-d', $fecha_fin);

            if (!$fi || !$ff) {
                throw new Exception("Formato de fecha inválido. Usa YYYY-MM-DD.");
            }

            if ($fi > $ff) {
                throw new Exception("La fecha de inicio no puede ser mayor que la fecha fin.");
            }

            // Rango completo (incluye el día fin)
            $fechaIniSql = $fi->format('Y-m-d') . ' 00:00:00';
            $fechaFinSql = $ff->format('Y-m-d') . ' 23:59:59';
            $whereFecha = " AND m.fecha BETWEEN '$fechaIniSql' AND '$fechaFinSql' ";

            // =====================================================
            // 🔹 FILTROS POR ALMACÉN $_SESSION['almacen_id']
            $sesion = intval($_SESSION['almacen_id'] ?? -1);
            if ($sesion < 0) {
                return ['status' => true, 'data' => $response];
            }

            $destino = intval($almacen_id);        // filtro de recibo, 0 = todos
            $origen = intval($id_almacen_origen); // filtro de envío, 0 = todos

            // Admin: usa los filtros. Usuario: su almacén queda fijo
            $destinoArribos = $sesion === 0 ? $destino : $sesion;
            $origenEnvios = $sesion === 0 ? $origen : $sesion;

            $whereArribos = $destinoArribos > 0 ? "AND m.almacen_destino_id = $destinoArribos" : "";
            $whereArribosOrigen = $origen > 0 ? "AND m.almacen_origen_id = $origen" : "";

            $whereEnvios = $origenEnvios > 0 ? "AND m.almacen_origen_id = $origenEnvios" : "";
            $whereEnviosOrigen = $destino > 0 ? "AND m.almacen_destino_id = $destino" : ""; // aquí filtra destino
            // =====================================================
            // 🔹 ARRIBOS INDIVIDUALES
            // =====================================================
            $sqlArribos = "
            SELECT 
                m.id, 
                m.fecha, 
                p.nombre AS producto, 
                p.sku,
                p.factor_conversion, 
                p.unidad_reporte, 
                 p.unidad_medida, 
                m.cantidad, 
                ao.nombre AS origen, 
                a.nombre as destino,
                u.nombre AS enviado_por,
                m.referencia_id

            FROM movimientos m

            JOIN productos p 
                ON m.producto_id = p.id

            JOIN almacenes ao 
                ON m.almacen_origen_id = ao.id
JOIN almacenes a 
                ON m.almacen_destino_id = a.id

            JOIN usuarios u 
                ON m.usuario_envia_id = u.id

            LEFT JOIN traspaso_masivo tm_ind 
                ON tm_ind.movimiento_id = m.id

            WHERE m.tipo = 'traspaso' 
            AND m.usuario_recibe_id IS NULL
            AND tm_ind.movimiento_id IS NULL

            $whereArribos
            $whereArribosOrigen
            $whereFecha

            ORDER BY m.fecha DESC
        ";

            $resA = $this->db->query($sqlArribos);
            if ($resA) {
                while ($row = $resA->fetch_assoc()) {
                    $row['tipo'] = 'individual';
                    $row['cantidad'] = (float) $row['cantidad'];
                    $row['factor_conversion'] = (float) $row['factor_conversion'];
                    $response['arribos'][] = $row;
                }
            }

            // =====================================================
            // 🔹 ARRIBOS MASIVOS
            // =====================================================
            $sqlArribosMasivos = "
            SELECT
                tm.id_traspaso_id,
                tm.codigo_traspaso,
                MIN(m.fecha) AS fecha,
                m.almacen_destino_id,
                a.nombre  AS destino,
                ao.nombre AS origen,
                u.nombre  AS enviado_por,
                SUM(m.cantidad) AS cant_total,
                COUNT(*)        AS total_productos,
                MAX(p.factor_conversion) AS factor_conversion,
                MAX(p.unidad_reporte)    AS unidad_reporte,
                 MAX(p.unidad_medida)    AS unidad_medida,
                GROUP_CONCAT(
                    CONCAT(p.nombre, '§', m.cantidad, '§', p.factor_conversion, '§', p.unidad_reporte, '§', p.unidad_medida)
                    SEPARATOR '|'
                ) AS productos_lista

            FROM movimientos m

            INNER JOIN productos p 
                ON m.producto_id = p.id

            INNER JOIN traspaso_masivo tm 
                ON tm.movimiento_id = m.id

            LEFT JOIN almacenes ao 
                ON m.almacen_origen_id = ao.id

            LEFT JOIN almacenes a 
                ON m.almacen_destino_id = a.id

            LEFT JOIN usuarios u 
                ON m.usuario_registra_id = u.id

            WHERE m.tipo = 'traspaso'
            AND m.usuario_recibe_id IS NULL

            $whereArribos
            $whereArribosOrigen
            $whereFecha

            GROUP BY
                tm.id_traspaso_id,
                tm.codigo_traspaso,
                m.almacen_destino_id,
                a.nombre,
                ao.nombre,
                u.nombre

            ORDER BY fecha DESC
        ";

            $resAM = $this->db->query($sqlArribosMasivos);
            if ($resAM) {
                while ($row = $resAM->fetch_assoc()) {
                    $row['tipo'] = 'masivo';
                    $row['cant_total'] = (float) $row['cant_total'];
                    $row['total_productos'] = (int) $row['total_productos'];
                    $row['factor_conversion'] = (float) $row['factor_conversion'];
                    $response['arribos'][] = $row;
                }
            }

            // =====================================================
            // 🔹 ENVÍOS INDIVIDUALES
            // =====================================================
            $sqlEnvios = "
            SELECT 
                m.id, 
                m.fecha, 
                m.almacen_destino_id,
                p.nombre AS producto,
                p.factor_conversion, 
                p.unidad_reporte, 
                p.unidad_medida as unidad_medida ,
                m.cantidad, 
                ad.nombre AS destino, 
                ad_origen.nombre as origen,
                m.usuario_recibe_id

            FROM movimientos m

            JOIN productos p 
                ON m.producto_id = p.id

            JOIN almacenes ad 
                ON m.almacen_destino_id = ad.id
 JOIN almacenes ad_origen 
                ON m.almacen_origen_id = ad_origen.id

            LEFT JOIN traspaso_masivo tm_ind 
                ON tm_ind.movimiento_id = m.id

            WHERE m.tipo = 'traspaso'
            AND tm_ind.movimiento_id IS NULL

            $whereEnvios
            $whereEnviosOrigen
            $whereFecha

            ORDER BY m.fecha DESC

            LIMIT 20
        ";

            $resE = $this->db->query($sqlEnvios);
            if ($resE) {
                while ($row = $resE->fetch_assoc()) {
                    $row['tipo'] = 'individual';
                    $row['cantidad'] = (float) $row['cantidad'];
                    $row['factor_conversion'] = (float) $row['factor_conversion'];
                    $row['estado'] = ($row['usuario_recibe_id']) ? 'Completado' : 'En Tránsito';
                    $response['envios'][] = $row;
                }
            }

            // =====================================================
            // 🔹 ENVÍOS MASIVOS
            // =====================================================
            $sqlEnviosMasivos = "
            SELECT
                tm.id_traspaso_id,
                tm.codigo_traspaso,
                tm.estado AS estado_grupo,
                MIN(m.fecha) AS fecha,
                m.almacen_origen_id,
                ao.nombre AS origen,
                ad.nombre AS destino,
                SUM(m.cantidad) AS cant_total,
                COUNT(*)        AS total_productos,
                SUM(CASE WHEN m.usuario_recibe_id IS NOT NULL THEN 1 ELSE 0 END) AS recibidos,
                MAX(p.factor_conversion) AS factor_conversion,
                MAX(p.unidad_reporte)    AS unidad_reporte,
               MAX(p.unidad_medida) as unidad_medida,
                  GROUP_CONCAT(
                    CONCAT(p.nombre, '§', m.cantidad, '§', p.factor_conversion, '§', p.unidad_reporte, '§', p.unidad_medida)
                    SEPARATOR '|'
                ) AS productos_lista
            FROM movimientos m

            INNER JOIN productos p 
                ON m.producto_id = p.id

            INNER JOIN traspaso_masivo tm 
                ON tm.movimiento_id = m.id

            LEFT JOIN almacenes ao 
                ON m.almacen_origen_id = ao.id

            LEFT JOIN almacenes ad 
                ON m.almacen_destino_id = ad.id

            WHERE m.tipo = 'traspaso'

            $whereEnvios
            $whereEnviosOrigen
            $whereFecha

            GROUP BY
                tm.id_traspaso_id,
                tm.codigo_traspaso,
                tm.estado,
                m.almacen_origen_id,
                ao.nombre,
                ad.nombre

            ORDER BY fecha DESC

            LIMIT 20
        ";

            $resEM = $this->db->query($sqlEnviosMasivos);
            if ($resEM) {
                while ($row = $resEM->fetch_assoc()) {
                    $row['tipo'] = 'masivo';
                    $row['cant_total'] = (float) $row['cant_total'];
                    $row['total_productos'] = (int) $row['total_productos'];
                    $row['recibidos'] = (int) $row['recibidos'];
                    $row['factor_conversion'] = (float) $row['factor_conversion'];

                    $estadoGrupo = strtolower($row['estado_grupo'] ?? '');
                    if ($estadoGrupo === 'cancelado') {
                        $row['estado'] = 'Cancelado';
                    } elseif ($estadoGrupo === 'recibido' || $row['recibidos'] === $row['total_productos']) {
                        $row['estado'] = 'Completado';
                    } else {
                        $row['estado'] = 'En Tránsito';
                    }

                    unset($row['estado_grupo']);
                    $response['envios'][] = $row;
                }
            }

            // Devolver las fechas usadas para que el frontend las muestre
            return [
                'status' => true,
                'data' => $response,
                'filtros' => [
                    'fecha_inicio' => $fi->format('Y-m-d'),
                    'fecha_fin' => $ff->format('Y-m-d')
                ]
            ];

        } catch (Exception $e) {

            error_log(
                "ERROR obtenerMovimientosPorRol: " .
                $e->getMessage()
            );

            return [
                'status' => false,
                'msg' => 'Error al obtener movimientos'
            ];
        }
    }
    public function registrarTraspaso($producto_id, $origen_id, $destino_id, $cantidad, $usuario_id, $obs = '')
    {
        try {

            $this->db->begin_transaction();

            // 🔹 1. Verificar stock (bloqueo FOR UPDATE)
            $stmtStock = $this->db->prepare("
            SELECT stock 
            FROM inventario 
            WHERE producto_id = ? 
            AND almacen_id = ? 
            FOR UPDATE
        ");

            $stmtStock->bind_param("ii", $producto_id, $origen_id);
            $stmtStock->execute();
            $resStock = $stmtStock->get_result()->fetch_assoc();

            if (!$resStock || $resStock['stock'] < $cantidad) {
                throw new Exception("Stock insuficiente en el almacén de origen.");
            }

            // 🔹 2. Restar stock origen
            $stmtOut = $this->db->prepare("
            UPDATE inventario 
            SET stock = stock - ? 
            WHERE producto_id = ? 
            AND almacen_id = ?
        ");

            $stmtOut->bind_param("dii", $cantidad, $producto_id, $origen_id);
            $stmtOut->execute();

            // 🔹 3. Registrar movimiento
            $tipo = 'traspaso';

            $stmtMov = $this->db->prepare("
            INSERT INTO movimientos 
            (producto_id, tipo, cantidad, almacen_origen_id, almacen_destino_id, usuario_registra_id, usuario_envia_id, observaciones) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

            $stmtMov->bind_param(
                "isdiiiis",
                $producto_id,
                $tipo,
                $cantidad,
                $origen_id,
                $destino_id,
                $usuario_id,
                $usuario_id,
                $obs
            );

            $stmtMov->execute();

            // 🔹 4. Commit
            $this->db->commit();

            return [
                'status' => true,
                'msg' => 'Envío registrado correctamente'
            ];

        } catch (Exception $e) {

            $this->db->rollback();

            error_log("ERROR registrarTraspaso: " . $e->getMessage());

            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        }
    }
    public function recibirTraspaso($movimiento_id, $usuario_id, $rol_id)
    {
        try {
            $this->db->begin_transaction();

            // 1. Movimiento
            $stmt = $this->db->prepare("
            SELECT producto_id, cantidad, almacen_origen_id, almacen_destino_id,
                   usuario_recibe_id, referencia_id
            FROM movimientos 
            WHERE id = ? 
            FOR UPDATE
        ");
            $stmt->bind_param("i", $movimiento_id);
            $stmt->execute();
            $mov = $stmt->get_result()->fetch_assoc();

            if (!$mov) {
                throw new Exception("El movimiento no existe.");
            }
            if ($mov['usuario_recibe_id'] !== null) {
                throw new Exception("Este traspaso ya fue recibido.");
            }

            $p_id = (int) $mov['producto_id'];
            $dest_id = (int) $mov['almacen_destino_id'];
            $orig_id = (int) $mov['almacen_origen_id'];
            $cantidad = (float) $mov['cantidad'];

            // ✅ CORREGIDO: el lote origen viene de referencia_id (INT, no float)
            $loteOrigenId = (int) $mov['referencia_id'];
            if ($loteOrigenId <= 0) {
                throw new Exception("El movimiento no tiene un lote origen válido (referencia_id = {$mov['referencia_id']}).");
            }

            // 2. Producto + conteo lotes
            $stmtProd = $this->db->prepare("SELECT id, sku, nombre FROM productos WHERE id = ? FOR UPDATE");
            $stmtProd->bind_param("i", $p_id);
            $stmtProd->execute();
            $prod = $stmtProd->get_result()->fetch_assoc();
            if (!$prod) {
                throw new Exception("El producto $p_id no existe.");
            }
            $skuRaw = $prod['sku'] ?? '';

            $stmtCount = $this->db->prepare("SELECT COUNT(*) AS total FROM lotes_stock WHERE producto_id = ?");
            $stmtCount->bind_param("i", $p_id);
            $stmtCount->execute();
            $totalLotes = (int) ($stmtCount->get_result()->fetch_assoc()['total'] ?? 0);

            $skuLimpio = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $skuRaw));
            $skuPrefix = substr($skuLimpio, 0, 4);
            if ($skuPrefix === '' || $skuPrefix === false) {
                $skuPrefix = 'PROD';
            }
            $siguienteLote = $totalLotes + 1;

            // 3. ✅ Obtener precio del LOTE ORIGEN (con lock)
            $stmtPrecioOrigen = $this->db->prepare("
            SELECT precio_compra_unitario, almacen_id
            FROM lotes_stock 
            WHERE id = ? 
            FOR UPDATE
        ");
            $stmtPrecioOrigen->bind_param("i", $loteOrigenId);
            $stmtPrecioOrigen->execute();
            $loteOrigenData = $stmtPrecioOrigen->get_result()->fetch_assoc();
            $stmtPrecioOrigen->close();

            if (!$loteOrigenData) {
                throw new Exception("El lote origen (ID $loteOrigenId) no existe.");
            }
            // Validación opcional pero MUY recomendable
            if ((int) $loteOrigenData['almacen_id'] !== $orig_id) {
                throw new Exception("El lote origen no pertenece al almacén de origen del movimiento.");
            }

            // ✅ Precio heredado del origen
            $precio_final = (float) $loteOrigenData['precio_compra_unitario'];

            // 4. Crear lote destino CON el precio heredado
            $codigo_lote = 'T-' . $skuPrefix . '-' . $siguienteLote;

            $stmtNewLote = $this->db->prepare("
            INSERT INTO lotes_stock (
                producto_id, almacen_id, codigo_lote,
                cantidad_inicial, cantidad_actual,
                precio_compra_unitario, estado_lote
            ) VALUES (?, ?, ?, ?, ?, ?, 'activo')
        ");
            $stmtNewLote->bind_param(
                "iisddd",
                $p_id,
                $dest_id,
                $codigo_lote,
                $cantidad,
                $cantidad,
                $precio_final   // ✅ precio real
            );
            $stmtNewLote->execute();
            $idLoteNuevo = $this->db->insert_id;

            // 5. ✅ Kardex con lote_origen REAL
            $observaciones = 'Arribo autorizado';

            $stmtKardex = $this->db->prepare("
            INSERT INTO kardex_movimientos_lotes (
                movimiento_id, lote_origen_id, lote_destino_id,
                producto_id, cantidad, usuario_id, observaciones
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
            $stmtKardex->bind_param(
                "iiiidis",
                $movimiento_id,
                $loteOrigenId,      // ✅ AHORA SÍ: el lote origen real, no 0
                $idLoteNuevo,
                $p_id,
                $cantidad,
                $usuario_id,
                $observaciones
            );
            $stmtKardex->execute();

            // 6. Inventario destino (sin cambios)
            $stmtInv = $this->db->prepare("
            INSERT INTO inventario (almacen_id, producto_id, stock, stock_minimo, stock_maximo)
            VALUES (?, ?, ?, 0, 0)
            ON DUPLICATE KEY UPDATE stock = stock + ?
        ");
            $stmtInv->bind_param("iidd", $dest_id, $p_id, $cantidad, $cantidad);
            $stmtInv->execute();

            // 7. Precios (sin cambios)
            $check = $this->db->prepare("
            SELECT id FROM precios_producto WHERE producto_id = ? AND almacen_id = ?
        ");
            $check->bind_param("ii", $p_id, $dest_id);
            $check->execute();
            if ($check->get_result()->num_rows === 0) {
                $copy = $this->db->prepare("
                INSERT INTO precios_producto (
                    producto_id, almacen_id,
                    precio_minorista, precio_mayorista, precio_distribuidor
                )
                SELECT producto_id, ?, precio_minorista, precio_mayorista, precio_distribuidor
                FROM precios_producto
                WHERE producto_id = ? AND almacen_id = ?
                LIMIT 1
            ");
                $copy->bind_param("iii", $dest_id, $p_id, $orig_id);
                $copy->execute();
            }

            // 8. Finalizar movimiento (sin cambios)
            if ($rol_id == 1) {
                $stmtFin = $this->db->prepare("
                UPDATE movimientos
                SET usuario_recibe_id = ?, usuario_autoriza_id = ?, fecha = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
                $stmtFin->bind_param("iii", $usuario_id, $usuario_id, $movimiento_id);
            } else {
                $stmtFin = $this->db->prepare("
                UPDATE movimientos
                SET usuario_recibe_id = ?, fecha = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
                $stmtFin->bind_param("ii", $usuario_id, $movimiento_id);
            }
            $stmtFin->execute();

            $this->db->commit();

            return [
                'status' => true,
                'message' => "Material recibido correctamente (Lote: $codigo_lote)"
            ];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("ERROR recibirTraspaso: " . $e->getMessage());
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function recibirTraspasoMasivo($id_traspaso_id, $usuario_id, $rol_id)
    {
        try {
            $this->db->begin_transaction();

            // 🔹 1. Cabecera del traspaso masivo
            $stmtTM = $this->db->prepare("
            SELECT id, codigo_traspaso, estado
            FROM traspaso_masivo
            WHERE id_traspaso_id = ?
            LIMIT 1
            FOR UPDATE
        ");
            $stmtTM->bind_param("i", $id_traspaso_id);
            $stmtTM->execute();
            $tm = $stmtTM->get_result()->fetch_assoc();

            if (!$tm) {
                throw new Exception("El traspaso masivo no existe.");
            }
            if ($tm['estado'] === 'recibido') {
                throw new Exception("Este traspaso masivo ya fue recibido.");
            }

            // 🔹 2. Movimientos del traspaso
            $stmtMovs = $this->db->prepare("
            SELECT m.id
            FROM movimientos m
            INNER JOIN traspaso_masivo tm ON tm.movimiento_id = m.id
            WHERE tm.id_traspaso_id = ?
              AND m.tipo = 'traspaso'
            ORDER BY m.id ASC
            FOR UPDATE
        ");
            $stmtMovs->bind_param("i", $id_traspaso_id);
            $stmtMovs->execute();
            $resMovs = $stmtMovs->get_result();

            $movimiento_ids = [];
            while ($row = $resMovs->fetch_assoc()) {
                $movimiento_ids[] = (int) $row['id'];
            }

            if (empty($movimiento_ids)) {
                throw new Exception("No hay movimientos asociados a este traspaso masivo.");
            }

            // 🔹 3. Recibir cada movimiento
            foreach ($movimiento_ids as $movimiento_id) {

                // 3.1 Movimiento
                $stmt = $this->db->prepare("
                SELECT producto_id, cantidad, almacen_origen_id, almacen_destino_id,
                       usuario_recibe_id, referencia_id
                FROM movimientos
                WHERE id = ?
                FOR UPDATE
            ");
                $stmt->bind_param("i", $movimiento_id);
                $stmt->execute();
                $mov = $stmt->get_result()->fetch_assoc();

                if (!$mov) {
                    throw new Exception("El movimiento $movimiento_id no existe.");
                }
                if ($mov['usuario_recibe_id'] !== null) {
                    throw new Exception("El movimiento $movimiento_id ya fue recibido.");
                }

                $p_id = (int) $mov['producto_id'];
                $dest_id = (int) $mov['almacen_destino_id'];
                $orig_id = (int) $mov['almacen_origen_id'];
                $cantidad = (float) $mov['cantidad'];

                // ✅ Validación del lote origen (obligatorio)
                $loteOrigenId = (int) ($mov['referencia_id'] ?? 0);
                if ($loteOrigenId <= 0) {
                    throw new Exception("El movimiento $movimiento_id no tiene lote origen válido (referencia_id = " . ($mov['referencia_id'] ?? 'NULL') . ").");
                }

                // 3.1.b Producto + conteo lotes
                $stmtProd = $this->db->prepare("
                SELECT id, sku, nombre
                FROM productos
                WHERE id = ?
                FOR UPDATE
            ");
                $stmtProd->bind_param("i", $p_id);
                $stmtProd->execute();
                $prod = $stmtProd->get_result()->fetch_assoc();

                if (!$prod) {
                    throw new Exception("El producto $p_id no existe.");
                }

                $skuRaw = $prod['sku'] ?? '';
                $nombreProd = $prod['nombre'] ?? 'Producto';

                $stmtCount = $this->db->prepare("
                SELECT COUNT(*) AS total FROM lotes_stock WHERE producto_id = ?
            ");
                $stmtCount->bind_param("i", $p_id);
                $stmtCount->execute();
                $totalLotes = (int) ($stmtCount->get_result()->fetch_assoc()['total'] ?? 0);

                $skuLimpio = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $skuRaw));
                $skuPrefix = substr($skuLimpio, 0, 4);
                if ($skuPrefix === '' || $skuPrefix === false) {
                    $skuPrefix = 'PROD';
                }
                $siguienteLote = $totalLotes + 1;

                // 3.1.c ✅ Obtener precio del LOTE ORIGEN (con lock)
                $stmtPrecioOrigen = $this->db->prepare("
                SELECT precio_compra_unitario, almacen_id
                FROM lotes_stock
                WHERE id = ?
                FOR UPDATE
            ");
                $stmtPrecioOrigen->bind_param("i", $loteOrigenId);
                $stmtPrecioOrigen->execute();
                $loteOrigenData = $stmtPrecioOrigen->get_result()->fetch_assoc();
                $stmtPrecioOrigen->close();

                if (!$loteOrigenData) {
                    throw new Exception("El lote origen (ID $loteOrigenId) del movimiento $movimiento_id no existe.");
                }
                if ((int) $loteOrigenData['almacen_id'] !== $orig_id) {
                    throw new Exception("El lote origen $loteOrigenId no pertenece al almacén de origen del movimiento $movimiento_id.");
                }

                // ✅ Precio heredado
                $precio_final = (float) $loteOrigenData['precio_compra_unitario'];

                // 3.2 Crear lote destino
                $codigo_lote = 'T-' . $skuPrefix . '-' . $siguienteLote;

                $stmtNewLote = $this->db->prepare("
                INSERT INTO lotes_stock (
                    producto_id, almacen_id, codigo_lote,
                    cantidad_inicial, cantidad_actual,
                    precio_compra_unitario, estado_lote
                ) VALUES (?, ?, ?, ?, ?, ?, 'activo')
            ");
                $stmtNewLote->bind_param(
                    "iisddd",
                    $p_id,
                    $dest_id,
                    $codigo_lote,
                    $cantidad,
                    $cantidad,
                    $precio_final    // ✅ precio real
                );
                $stmtNewLote->execute();
                $idLoteNuevo = $this->db->insert_id;

                // 3.3 Kardex con lote_origen real
                $observaciones = 'Arribo autorizado (masivo) - ' . $nombreProd;

                $stmtKardex = $this->db->prepare("
                INSERT INTO kardex_movimientos_lotes (
                    movimiento_id, lote_origen_id, lote_destino_id,
                    producto_id, cantidad, usuario_id, observaciones
                ) VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
                $stmtKardex->bind_param(
                    "iiiidis",
                    $movimiento_id,
                    $loteOrigenId,           // ✅ lote origen real
                    $idLoteNuevo,
                    $p_id,
                    $cantidad,
                    $usuario_id,
                    $observaciones
                );
                $stmtKardex->execute();

                // 3.4 Inventario destino
                $stmtInv = $this->db->prepare("
                INSERT INTO inventario (almacen_id, producto_id, stock, stock_minimo, stock_maximo)
                VALUES (?, ?, ?, 0, 0)
                ON DUPLICATE KEY UPDATE stock = stock + ?
            ");
                $stmtInv->bind_param("iidd", $dest_id, $p_id, $cantidad, $cantidad);
                $stmtInv->execute();

                // 3.5 Precios (copiar si no existen)
                $check = $this->db->prepare("
                SELECT id FROM precios_producto WHERE producto_id = ? AND almacen_id = ?
            ");
                $check->bind_param("ii", $p_id, $dest_id);
                $check->execute();
                if ($check->get_result()->num_rows === 0) {
                    $copy = $this->db->prepare("
                    INSERT INTO precios_producto (
                        producto_id, almacen_id,
                        precio_minorista, precio_mayorista, precio_distribuidor
                    )
                    SELECT producto_id, ?, precio_minorista, precio_mayorista, precio_distribuidor
                    FROM precios_producto
                    WHERE producto_id = ? AND almacen_id = ?
                    LIMIT 1
                ");
                    $copy->bind_param("iii", $dest_id, $p_id, $orig_id);
                    $copy->execute();
                }

                // 3.6 Finalizar movimiento
                if ($rol_id == 1) {
                    $stmtFin = $this->db->prepare("
                    UPDATE movimientos
                    SET usuario_recibe_id = ?, usuario_autoriza_id = ?, fecha = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                    $stmtFin->bind_param("iii", $usuario_id, $usuario_id, $movimiento_id);
                } else {
                    $stmtFin = $this->db->prepare("
                    UPDATE movimientos
                    SET usuario_recibe_id = ?, fecha = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                    $stmtFin->bind_param("ii", $usuario_id, $movimiento_id);
                }
                $stmtFin->execute();
            }

            // 🔹 4. Marcar traspaso como recibido
            $stmtTMfin = $this->db->prepare("
            UPDATE traspaso_masivo SET estado = 'recibido' WHERE id_traspaso_id = ?
        ");
            $stmtTMfin->bind_param("i", $id_traspaso_id);
            $stmtTMfin->execute();

            $this->db->commit();

            $total = count($movimiento_ids);

            return [
                'status' => true,
                'message' => "Traspaso masivo recibido correctamente ($total movimientos, código: {$tm['codigo_traspaso']})"
            ];

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("ERROR recibirTraspasoMasivo: " . $e->getMessage());
            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function obtenerReporteLotesPorReferencia($movimiento_id)
    {
        try {
            $movimientoId = (int) $movimiento_id;
            if ($movimientoId <= 0) {
                throw new Exception("El referencia_id proporcionado no es válido.");
            }

            $sql = "
            SELECT
            a.nombre as almacen_origen,
            a2.nombre as almacen_destino,
              
                m.id AS movimiento_id,
               
                m.fecha,
               
                m.cantidad,
                m.observaciones,
               
               
                p.nombre AS nombre_producto,
                p.unidad_medida,
                p.unidad_reporte,
                p.factor_conversion AS factor,
                ls.id AS lote_id,
                ls.codigo_lote AS nombre_lote,
                
                
              
               
              
                u.nombre AS usuario_envia_nombre
            FROM movimientos m
            INNER JOIN lotes_stock ls
                ON ls.id = m.referencia_id
            INNER JOIN productos p
                ON p.id = m.producto_id
            LEFT JOIN usuarios u
                ON u.id = m.usuario_envia_id
                 INNER JOIN  almacenes a on m.almacen_origen_id=a.id
                   INNER JOIN  almacenes a2 on m.almacen_destino_id=a2.id
            WHERE m.id = ?
            ORDER BY m.id ASC, ls.id ASC
        ";

            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error al preparar la consulta del reporte: " . $this->db->error);
            }

            $stmt->bind_param("i", $movimientoId);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $detalle = [];
            while ($row = $resultado->fetch_assoc()) {
                $cantidad = (float) ($row['cantidad'] ?? 0);
                $factor = (float) ($row['factor'] ?? 1);

                $row['cantidad'] = $cantidad;
                $row['factor'] = $factor;
                $row['cantidad_convertida'] = $cantidad * $factor;

                $detalle[] = $row;
            }
            $stmt->close();

            return [
                'status' => true,
                'total_registros' => count($detalle),
                'data' => $detalle
            ];

        } catch (Exception $e) {
            error_log("ERROR obtenerReporteLotesPorReferencia: " . $e->getMessage());
            return [
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
    public function obtenerReporteTraspasoMasivo($id_traspaso_id)
    {
        try {
            $idTraspaso = (int) $id_traspaso_id;
            if ($idTraspaso <= 0) {
                throw new Exception("El id_traspaso_id proporcionado no es válido.");
            }

            $sql = "
            SELECT
            a.nombre as almacen_origen,
            a2.nombre as almacen_destino,
              
                tm.id_traspaso_id,
                tm.codigo_traspaso,
               
                m.fecha AS fecha_traspaso,
                m.id AS movimiento_id,
               
               
                m.cantidad,
                m.observaciones,
               
                p.nombre AS nombre_producto,
                p.unidad_medida,
                p.unidad_reporte,
                p.factor_conversion AS factor,
                ls.id AS lote_id,
                ls.codigo_lote AS nombre_lote,
              
                
                u.nombre AS usuario_envia_nombre
            FROM traspaso_masivo tm
            INNER JOIN movimientos m
                ON m.id = tm.movimiento_id
            INNER JOIN lotes_stock ls
                ON ls.id = m.referencia_id
            INNER JOIN productos p
                ON p.id = m.producto_id
                 INNER JOIN  almacenes a on m.almacen_origen_id=a.id
                   INNER JOIN  almacenes a2 on m.almacen_destino_id=a2.id
            LEFT JOIN usuarios u
                ON u.id = m.usuario_envia_id
            WHERE tm.id_traspaso_id = ?
            ORDER BY m.id ASC, ls.id ASC, tm.id ASC
        ";

            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error al preparar el reporte de traspaso masivo: " . $this->db->error);
            }

            $stmt->bind_param("i", $idTraspaso);
            $stmt->execute();
            $resultado = $stmt->get_result();

            $detalle = [];
            while ($row = $resultado->fetch_assoc()) {
                $cantidad = (float) ($row['cantidad'] ?? 0);
                $factor = (float) ($row['factor'] ?? 1);

                $row['cantidad'] = $cantidad;
                $row['factor'] = $factor;
                $row['cantidad_convertida'] = $cantidad * $factor;

                $detalle[] = $row;
            }
            $stmt->close();

            return [
                'status' => true,
                'id_traspaso_id' => $idTraspaso,
                'codigo_traspaso' => $detalle[0]['codigo_traspaso'] ?? null,
                'total_registros' => count($detalle),
                'data' => $detalle
            ];

        } catch (Exception $e) {
            error_log("ERROR obtenerReporteTraspasoMasivo: " . $e->getMessage());
            return [
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}
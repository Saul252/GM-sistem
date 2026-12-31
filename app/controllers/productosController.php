<?php

// 🔧 SESSION_START SIEMPRE PRIMERO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ob_start();

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../models/mermasModel.php';
require_once __DIR__ . '/../models/almacen_model.php';
require_once __DIR__ . '/../models/almacen/productosModel.php';

require_once __DIR__ . '/../models/almacen/productosMasivoModel.php';

$productosMasivoModel = new ProductosMasivoModel($conexion);

$productosModel = new ProductoModel($conexion);
$mermasModel = new MermasModel($conexion);
$almacenModel = new AlmacenModel($conexion);


// ========================================
// ACTION
// ========================================

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ========================================
    // GUARDAR OPCIÓN DE MEDIDA
    // ========================================

    case 'guardarOpcionMedida':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json; charset=utf-8');

        try {

            $data = [
                'producto_id' => intval($_POST['producto_id'] ?? 0),
                'nombre' => trim($_POST['nombre'] ?? ''),
                'equivalencia' => floatval($_POST['equivalencia'] ?? 0)
            ];

            if ($data['producto_id'] <= 0) {
                throw new Exception("Producto inválido");
            }

            if ($data['nombre'] === '') {
                throw new Exception("Nombre requerido");
            }

            if ($data['equivalencia'] <= 0) {
                throw new Exception("Equivalencia inválida");
            }

            $resultado = $productosModel->guardarOpcionMedida($data);

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;



    // ========================================
    // OBTENER DETALLE PRODUCTO
    // ========================================

    case 'obtenerProductoDetalle':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_GET['id'] ?? 0);
            $almacen_id = intval($_GET['almacen_id'] ?? 0);

            if ($id <= 0 || $almacen_id <= 0) {

                echo json_encode([
                    'status' => 'error',
                    'message' => 'Parámetros incompletos'
                ]);

                exit;
            }

            $resultado = $productosModel
                ->obtenerProductoPorAlmacen($id, $almacen_id);

            if ($resultado['status']) {

                echo json_encode([
                    'status' => 'success',
                    'producto' => $resultado['data']
                ]);

            } else {

                echo json_encode([
                    'status' => 'error',
                    'message' => $resultado['msg']
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;

    case 'guardarProducto':
        while (ob_get_level())
            ob_end_clean(); // Asegurar respuesta limpia, quitar despues para un solo almacen ya que este es para cf
        header('Content-Type: application/json');
        $factor_conversion = floatval($_POST['factor_conversion'] ?? 1);
        if ($factor_conversion <= 0)
            $factor_conversion = 1;

        $p_minorista = floatval($_POST['precio_minorista'] ?? 0);
        $p_mayorista = floatval($_POST['precio_mayorista'] ?? 0);
        $p_distribuidor = floatval($_POST['precio_distribuidor'] ?? 0);

        $pmin = $p_minorista > 0 ? ($p_minorista / $factor_conversion) : 0;
        $pmay = $p_mayorista > 0 ? ($p_mayorista / $factor_conversion) : 0;
        $pdi = $p_distribuidor > 0 ? ($p_distribuidor / $factor_conversion) : 0;



        $datos = [
            'sku' => trim($_POST['sku'] ?? ''),
            'nombre' => trim($_POST['nombre'] ?? ''),
            'categoria_id' => $_POST['categoria_id'] ?? null,
            'unidad_medida' => $_POST['unidad_medida'] ?? 'PZA',
            'unidad_reporte' => $_POST['unidad_reporte'] ?? '',
            'factor_conversion' => floatval($_POST['factor_conversion'] ?? 1),
            'precio_adquisicion' => 0,
            'impuesto_iva' => floatval($_POST['impuesto_iva'] ?? 16.00),
            'descripcion' => $_POST['description'] ?? '',
            'fiscal_clave_prod' => $_POST['fiscal_clave_prod'] ?? '',
            'fiscal_clave_unidad' => $_POST['fiscal_clave_unidad'] ?? '',
            'precio_minorista' => $pmin,
            'precio_mayorista' => $pmay,
            'precio_distribuidor' => $pdi
        ];

        if (empty($datos['sku']) || empty($datos['nombre'])) {
            echo json_encode(['status' => 'error', 'message' => 'SKU y Nombre son obligatorios']);
            exit;
        }
        //$nuevoId = $this->productoModel->guardarCompleto($datos);//este es el original para un solo almacen
        $nuevoId = $productosModel->guardarCompletoMultiALmacen($datos);

        if ($nuevoId) {
            echo json_encode(['status' => 'success', 'message' => 'Producto registrado exitosamente', 'id' => $nuevoId]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error al guardar el producto.']);
        }
        exit;

    case 'getCategoriasJSON':
        while (ob_get_level())
            ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $categorias = $almacenModel->getCategorias();
            echo json_encode($categorias ?: []);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;

    case 'getUnidadesMedidaJSON':
        while (ob_get_level())
            ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $unidadesMedida = $almacenModel->getUnidadesMedida();
            echo json_encode($unidadesMedida ?: []);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;

    // Añade este método antes del final de la llave de la clase }


    case 'obtnerMedidas':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_GET['id'] ?? 0);

            if ($id <= 0) {

                echo json_encode([
                    'status' => 'error',
                    'message' => 'Parámetros incompletos'
                ]);

                exit;
            }

            $medidas = $productosModel
                ->listarMedidas($id);

            if ($medidas['status']) {

                echo json_encode([
                    'status' => 'success',
                    'producto' => $medidas
                ]);

            } else {

                echo json_encode([
                    'status' => 'error',
                    'message' => $medidas['msg']
                ]);
            }

        } catch (Exception $e) {

            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        exit;

    // ========================================
    // ACTUALIZAR MEDIDA
    // ========================================

    case 'actualizarMedidaAdicional':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_POST['id'] ?? 0);
            $producto_id = intval($_POST['producto_id'] ?? 0);
            $nombre = trim($_POST['nombre_edit'] ?? '');
            $rawEquiv = floatval($_POST['equivalencia'] ?? 0);
            $base = floatval($_POST['base'] ?? 0);
            $equivalencia = ($rawEquiv != 0) ? (1 / $rawEquiv) : 0;

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            if ($producto_id <= 0) {
                throw new Exception("Producto inválido");
            }

            if ($nombre === '') {
                throw new Exception("Nombre requerido");
            }

            if ($equivalencia <= 0) {
                throw new Exception("Equivalencia inválida");
            }
            if ($base > 1) {
                $equivalenciaFinal = 1 / $base;

            } else {
                $equivalenciaFinal = 1 / $equivalencia;

            }

            $resultado = $productosModel->actualizarMedidaAdicional(
                $id,
                $producto_id,
                $nombre,
                $equivalenciaFinal
            );

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;

    case 'eliminarProductoTotal':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception("Método no permitido");
            }

            $producto_id = intval($_POST['producto_id'] ?? 0);

            if ($producto_id <= 0) {
                throw new Exception("Producto inválido");
            }

            $resultado = $productosModel->eliminarProductoTotal($producto_id);

            // Mismo formato de respuesta que tus otras acciones
            echo json_encode([
                'status' => $resultado['success'],
                'message' => $resultado['message']
            ]);

        } catch (Throwable $e) {

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;

    // ========================================
    // ELIMINAR MEDIDA
    // ========================================

    case 'eliminarMedidaAdicional':

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        try {

            $id = intval($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID inválido");
            }

            $resultado = $productosModel->eliminarMedidaAdicional($id);

            echo json_encode($resultado);

        } catch (Exception $e) {

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;

    case 'guardarProductosCsv':
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=utf-8');

        $responder = static function (int $httpCode, array $payload): void {
            http_response_code($httpCode);
            echo json_encode($payload, JSON_UNESCAPED_UNICODE);
            exit;
        };

        // ------------------------------------------------------------------
        // 1. Validar llegada de archivo CSV
        // ------------------------------------------------------------------
        if (empty($_FILES['archivo_csv']) || !is_array($_FILES['archivo_csv'])) {
            $responder(400, [
                'status' => 'error',
                'message' => 'No se recibió el archivo CSV (campo esperado: archivo_csv).',
                'motivo' => 'archivo_faltante',
                'errores' => [],
            ]);
        }

        $archivo = $_FILES['archivo_csv'];
        $errorUpload = (int) ($archivo['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($errorUpload !== UPLOAD_ERR_OK) {
            $mensajesUpload = [
                UPLOAD_ERR_INI_SIZE => 'El archivo excede upload_max_filesize en php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo permitido por el formulario.',
                UPLOAD_ERR_PARTIAL => 'El archivo se subió de forma incompleta.',
                UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo.',
                UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal en el servidor.',
                UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el archivo en disco.',
                UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida.',
            ];
            $responder(400, [
                'status' => 'error',
                'message' => $mensajesUpload[$errorUpload] ?? 'Error desconocido al subir el archivo.',
                'motivo' => 'error_upload_' . $errorUpload,
                'errores' => [],
            ]);
        }

        $tmpPath = (string) ($archivo['tmp_name'] ?? '');
        $nombreOriginal = (string) ($archivo['name'] ?? '');
        $tamBytes = (int) ($archivo['size'] ?? 0);
        $maxBytes = 5 * 1024 * 1024; // 5 MB

        if ($tamBytes <= 0 || $tamBytes > $maxBytes || !is_uploaded_file($tmpPath)) {
            $responder(400, [
                'status' => 'error',
                'message' => $tamBytes > $maxBytes
                    ? 'El archivo supera el límite permitido de 5 MB.'
                    : 'Archivo inválido o no subido por HTTP.',
                'motivo' => 'archivo_invalido',
                'errores' => [],
            ]);
        }

        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            $responder(400, [
                'status' => 'error',
                'message' => 'Solo se permiten archivos con extensión .csv.',
                'motivo' => 'extension_invalida',
                'errores' => [],
            ]);
        }

        // ------------------------------------------------------------------
        // 2. Parámetros de importación
        //    Almacén por defecto: POST → SESIÓN → 1  (si ≤ 0, forzar 1)
        //    IVA por defecto: POST → 16%
        //    Modo: 'validar' | 'guardar_parcial' | 'guardar_atomico'
        // ------------------------------------------------------------------
        $almacenSesion = (int) ($_SESSION['almacen_id'] ?? 0);
        $almacenPorDefecto = (int) ($_POST['select_almacen_id'] ?? $_POST['almacen_id'] ?? $almacenSesion);
        if ($almacenPorDefecto <= 0) {
            $almacenPorDefecto = 1;
        }

        $modo = strtolower(trim((string) ($_POST['modo'] ?? 'guardar_atomico')));
        if (!in_array($modo, ['validar', 'guardar_parcial', 'guardar_atomico'], true)) {
            $modo = 'guardar_atomico';
        }

        $ivaDefecto = isset($_POST['impuesto_iva']) && $_POST['impuesto_iva'] !== ''
            ? (float) $_POST['impuesto_iva']
            : 16.0;
        if ($ivaDefecto < 0) {
            $ivaDefecto = 16.0;
        }

        // ------------------------------------------------------------------
        // 3. Leer y auditar filas del CSV antes de guardar
        // ------------------------------------------------------------------
        try {
            $filasRaw = $productosMasivoModel->csvProd_leerArchivo($tmpPath, $almacenPorDefecto);
        } catch (Throwable $e) {
            $responder(400, [
                'status' => 'error',
                'message' => 'No se pudo leer el CSV: ' . $e->getMessage(),
                'motivo' => 'lectura_csv',
                'errores' => [],
            ]);
        }

        if (empty($filasRaw)) {
            $responder(400, [
                'status' => 'error',
                'message' => 'El CSV está vacío o no tiene filas de productos.',
                'motivo' => 'csv_vacio',
                'errores' => [],
            ]);
        }

        $erroresValidacion = [];
        $filasNormalizadas = [];
        $skusVistosEnCsv = [];

        foreach ($filasRaw as $idx => $raw) {
            $filaNum = $idx + 2; // fila 1 = encabezados
            $motivosFila = [];

            $sku = trim((string) ($raw['sku'] ?? ''));
            $nombre = trim((string) ($raw['nombre'] ?? ''));

            // ---- Almacén por fila: CSV si viene > 0, si no default (sesión/POST/1) ----
            $almacenFila = isset($raw['almacen']) && trim((string) $raw['almacen']) !== ''
                ? (int) $raw['almacen']
                : $almacenPorDefecto;
            if ($almacenFila <= 0) {
                $almacenFila = $almacenPorDefecto; // garantizado ≥ 1
            }

            $unidadMedida = trim((string) ($raw['unidad_medida'] ?? 'PZA'));
            $unidadReporte = trim((string) ($raw['unidad_reporte'] ?? $unidadMedida));

            $factorRaw = str_replace(',', '.', trim((string) ($raw['factor_conversion'] ?? '1')));
            $factor = is_numeric($factorRaw) ? (float) $factorRaw : 0.0;

            $parsePrecio = static function ($val): float {
                $limpio = str_replace(['$', ',', ' '], ['', '', ''], trim((string) $val));
                return is_numeric($limpio) ? (float) $limpio : -1.0;
            };

            $pMinRaw = $parsePrecio($raw['precio_minorista'] ?? 0);
            $pMayRaw = $parsePrecio($raw['precio_mayorista'] ?? 0);
            $pDisRaw = $parsePrecio($raw['precio_distribuidor'] ?? 0);

            // ---- IVA por fila: CSV si viene, si no default (16%) ----
            $ivaRaw = isset($raw['impuesto_iva']) && trim((string) $raw['impuesto_iva']) !== ''
                ? $parsePrecio($raw['impuesto_iva'])
                : $ivaDefecto;

            // ---- Validaciones ----
            if ($sku === '') {
                $motivosFila[] = 'Falta SKU.';
            } else {
                $skuKey = mb_strtolower($sku);
                if (isset($skusVistosEnCsv[$skuKey])) {
                    $motivosFila[] = "SKU duplicado dentro del CSV (repetido en fila {$skusVistosEnCsv[$skuKey]}).";
                } else {
                    $skusVistosEnCsv[$skuKey] = $filaNum;
                }
            }

            if ($nombre === '')
                $motivosFila[] = 'Falta el nombre del producto.';
            if ($unidadMedida === '')
                $motivosFila[] = 'Falta unidad_medida.';
            if ($factor <= 0)
                $motivosFila[] = 'factor_conversion debe ser un número mayor a 0.';
            if ($pMinRaw < 0 || $pMayRaw < 0 || $pDisRaw < 0) {
                $motivosFila[] = 'Uno o más precios no son numéricos o son negativos.';
            }
            if ($ivaRaw < 0)
                $motivosFila[] = 'impuesto_iva inválido.';

            if (!empty($motivosFila)) {
                $erroresValidacion[] = [
                    'fila' => $filaNum,
                    'sku' => $sku,
                    'nombre' => $nombre,
                    'errores' => $motivosFila,
                    'detalle' => implode(' ', $motivosFila),
                ];
                continue;
            }

            // Misma conversión de precios que guardarProducto individual
            $pMin = $pMinRaw > 0 ? ($pMinRaw / $factor) : 0.0;
            $pMay = $pMayRaw > 0 ? ($pMayRaw / $factor) : 0.0;
            $pDis = $pDisRaw > 0 ? ($pDisRaw / $factor) : 0.0;

            $categoriaId = isset($raw['categoria_id']) && trim((string) $raw['categoria_id']) !== ''
                ? (int) $raw['categoria_id']
                : 0;

            $filasNormalizadas[] = [
                'fila_original' => $filaNum,
                'sku' => $sku,
                'nombre' => $nombre,
                'categoria_id' => $categoriaId,
                'unidad_medida' => $unidadMedida,
                'unidad_reporte' => $unidadReporte,
                'factor_conversion' => $factor,
                'precio_adquisicion' => 0,
                'impuesto_iva' => $ivaRaw,
                'descripcion' => trim((string) ($raw['descripcion'] ?? '')),
                'fiscal_clave_prod' => trim((string) ($raw['fiscal_clave_prod'] ?? '')),
                'fiscal_clave_unidad' => trim((string) ($raw['fiscal_clave_unidad'] ?? '')),
                'precio_minorista' => $pMin,
                'precio_mayorista' => $pMay,
                'precio_distribuidor' => $pDis,
                'stock' => 0,
                'stock_minimo' => isset($raw['stock_minimo']) && is_numeric($raw['stock_minimo'])
                    ? (float) $raw['stock_minimo'] : 0.0,
                'imagen' => '',
                'almacen' => $almacenFila,
            ];
        }

        // ------------------------------------------------------------------
        // 4. Modo PRE-VALIDACIÓN (reportar errores antes de guardar)
        // ------------------------------------------------------------------
        if ($modo === 'validar') {
            $tieneErrores = !empty($erroresValidacion);
            $responder($tieneErrores ? 422 : 200, [
                'status' => $tieneErrores ? 'warning' : 'success',
                'phase' => 'preview',
                'message' => $tieneErrores
                    ? sprintf(
                        'Se encontraron %d fila(s) con errores y %d lista(s) para importar. Revisa antes de confirmar.',
                        count($erroresValidacion),
                        count($filasNormalizadas)
                    )
                    : sprintf('Archivo válido: %d producto(s) listos para guardar.', count($filasNormalizadas)),
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'validas' => count($filasNormalizadas),
                    'con_error' => count($erroresValidacion),
                ],
                'errores' => $erroresValidacion,
            ]);
        }

        // Guardado atómico: si hay errores de validación, no tocar BD
        if ($modo === 'guardar_atomico' && !empty($erroresValidacion)) {
            $responder(422, [
                'status' => 'error',
                'phase' => 'validation_failed',
                'message' => 'No se guardó ningún producto porque el CSV contiene errores de validación.',
                'motivo' => 'errores_en_csv',
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'validas' => count($filasNormalizadas),
                    'con_error' => count($erroresValidacion),
                ],
                'errores' => $erroresValidacion,
            ]);
        }

        if (empty($filasNormalizadas)) {
            $responder(422, [
                'status' => 'error',
                'message' => 'Ninguna fila pasó la validación; no se guardó ningún producto.',
                'motivo' => 'sin_filas_validas',
                'errores' => $erroresValidacion,
            ]);
        }

        // ------------------------------------------------------------------
        // 5. Escribir CSV temporal normalizado para reutilizar
        //    csvProd_guardarMasivoMultiAlmacen()
        // ------------------------------------------------------------------
        $tmpNormalizado = tempnam(sys_get_temp_dir(), 'csvprod_norm_');
        if ($tmpNormalizado === false) {
            $responder(500, [
                'status' => 'error',
                'message' => 'No se pudo preparar el archivo temporal para guardar.',
                'motivo' => 'tempnam_error',
                'errores' => $erroresValidacion,
            ]);
        }

        $fp = fopen($tmpNormalizado, 'w');
        $headers = array_keys($filasNormalizadas[0]);
        fputcsv($fp, $headers);
        foreach ($filasNormalizadas as $row) {
            fputcsv($fp, array_values($row));
        }
        fclose($fp);

        $atomico = ($modo === 'guardar_atomico');
        $resModelo = $productosMasivoModel->csvProd_guardarMasivoMultiAlmacen(
            $tmpNormalizado,
            $almacenPorDefecto,
            $atomico
        );
        @unlink($tmpNormalizado);

        // Combinar errores previos de validación + errores de BD por fila
        $erroresBD = [];
        foreach (($resModelo['errores'] ?? []) as $err) {
            $idxNorm = max(0, ((int) ($err['fila'] ?? 2)) - 2);
            $filaReal = $filasNormalizadas[$idxNorm]['fila_original'] ?? ($err['fila'] ?? 0);
            $erroresBD[] = [
                'fila' => $filaReal,
                'sku' => $err['sku'] ?? '',
                'errores' => [$err['error'] ?? 'Error al insertar en base de datos.'],
                'detalle' => $err['error'] ?? 'Error al insertar en base de datos.',
            ];
        }

        $todosErrores = array_merge($erroresValidacion, $erroresBD);
        $insertados = (int) ($resModelo['insertados'] ?? 0);

        if (!empty($resModelo['ok']) && $insertados > 0) {
            $parcial = !empty($todosErrores);
            $responder(200, [
                'status' => $parcial ? 'partial' : 'success',
                'phase' => 'saved',
                'message' => $parcial
                    ? "Se guardaron {$insertados} producto(s), pero hubo " . count($todosErrores) . ' incidencia(s).'
                    : "Se registraron {$insertados} producto(s) exitosamente.",
                'resumen' => [
                    'total_filas' => count($filasRaw),
                    'insertados' => $insertados,
                    'errores' => count($todosErrores),
                ],
                'ids' => $resModelo['ids'] ?? [],
                'errores' => $todosErrores,
            ]);
        }

        $motivoPrincipal = $todosErrores[0]['detalle']
            ?? ($resModelo['errores'][0]['error'] ?? 'Error desconocido al guardar en base de datos.');

        $responder(500, [
            'status' => 'error',
            'phase' => 'save_failed',
            'message' => 'No se pudo guardar la carga masiva: ' . $motivoPrincipal,
            'motivo' => $motivoPrincipal,
            'resumen' => [
                'total_filas' => count($filasRaw),
                'insertados' => 0,
                'errores' => count($todosErrores),
            ],
            'errores' => $todosErrores,
        ]);
        exit;

    // ========================================
    // DEFAULT
    // ========================================

    default:

        while (ob_get_level())
            ob_end_clean();

        header('Content-Type: application/json');

        echo json_encode([
            'status' => false,
            'message' => 'Acción no válida'
        ]);

        exit;
}

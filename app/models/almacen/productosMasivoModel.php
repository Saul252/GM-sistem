<?php

class ProductosMasivoModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    /**
     * Lee un archivo CSV y devuelve filas asociativas listas para carga masiva.
     * Soporta delimitador coma (,) o punto y coma (;), y UTF-8 con BOM.
     */
    public function csvProd_leerArchivo(string $rutaArchivo, int $almacenPorDefecto = 0): array
    {
        if (!is_readable($rutaArchivo)) {
            throw new Exception("No se puede leer el archivo CSV.");
        }

        $handle = fopen($rutaArchivo, 'r');
        if ($handle === false) {
            throw new Exception("Error al abrir el archivo CSV.");
        }

        $primeraLinea = fgets($handle);
        if ($primeraLinea === false) {
            fclose($handle);
            return [];
        }

        $primeraLinea = preg_replace('/^\xEF\xBB\xBF/', '', $primeraLinea);
        $delimitador = (substr_count($primeraLinea, ';') > substr_count($primeraLinea, ',')) ? ';' : ',';

        $encabezados = str_getcsv($primeraLinea, $delimitador);
        $encabezados = array_map(static function ($col) {
            return strtolower(trim((string) $col));
        }, $encabezados);

        $filas = [];
        while (($datosFila = fgetcsv($handle, 0, $delimitador)) !== false) {
            if (count(array_filter($datosFila, static fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $filaAssoc = [];
            foreach ($encabezados as $i => $columna) {
                if ($columna === '') {
                    continue;
                }
                $filaAssoc[$columna] = isset($datosFila[$i]) ? trim((string) $datosFila[$i]) : '';
            }

            if ($almacenPorDefecto > 0 && (!isset($filaAssoc['almacen']) || $filaAssoc['almacen'] === '')) {
                $filaAssoc['almacen'] = $almacenPorDefecto;
            }

            $filas[] = $filaAssoc;
        }

        fclose($handle);
        return $filas;
    }

    /**
     * Obtiene los IDs de todos los almacenes activos ordenados por ID.
     *
     * @return int[]
     */
    private function csvProd_obtenerAlmacenesActivos(): array
    {
        $sql = "SELECT id FROM almacenes WHERE activo = 1 ORDER BY id ASC";
        $res = $this->db->query($sql);
        if (!$res) {
            throw new Exception("Error al consultar almacenes activos: " . $this->db->error);
        }

        $ids = [];
        while ($row = $res->fetch_assoc()) {
            $ids[] = (int) $row['id'];
        }
        return $ids;
    }

    /**
     * Inserta 1 producto + sus opciones de medida (una sola vez),
     * y luego precios_producto + inventario para TODOS los almacenes activos.
     *
     * @param array<string, mixed> $datos
     * @param array<string, mysqli_stmt> $stmts
     * @param int[] $almacenesActivos
     */
    private function csvProd_insertarFilaEnTransaccion(array $datos, array $stmts, array $almacenesActivos): int
    {
        $sku = trim((string) ($datos['sku'] ?? ''));
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $descripcion = (string) ($datos['descripcion'] ?? '');
        $unidadMedida = trim((string) ($datos['unidad_medida'] ?? ''));
        $unidadReporte = trim((string) ($datos['unidad_reporte'] ?? $unidadMedida));
        $factor = floatval($datos['factor_conversion'] ?? 1);
        $fiscalProd = (string) ($datos['fiscal_clave_prod'] ?? '');
        $fiscalUnidad = (string) ($datos['fiscal_clave_unidad'] ?? '');
        $precioAdq = floatval($datos['precio_adquisicion'] ?? 0);
        $iva = floatval($datos['impuesto_iva'] ?? 0);
        $categoriaId = intval($datos['categoria_id'] ?? 0);
        $imagen = ''; // Sin imagen en carga masiva

        if ($sku === '' || $nombre === '') {
            throw new Exception("SKU y nombre son obligatorios.");
        }
        if ($factor <= 0) {
            throw new Exception("El factor de conversión debe ser mayor a 0.");
        }
        if (empty($almacenesActivos)) {
            throw new Exception("No hay almacenes activos para asignar precios e inventario.");
        }

        // 1. Producto (una sola vez)
        $stmts['prod']->bind_param(
            "sssssdssddi",
            $sku,
            $nombre,
            $descripcion,
            $unidadMedida,
            $unidadReporte,
            $factor,
            $fiscalProd,
            $fiscalUnidad,
            $precioAdq,
            $iva,
            $categoriaId

        );
        if (!$stmts['prod']->execute()) {
            throw new Exception("Error al insertar producto ({$sku}): " . $stmts['prod']->error);
        }
        $productoId = (int) $this->db->insert_id;

        // 2. Opciones de medida (una sola vez, ligadas al producto)
        $medidas = ($factor == 1.0)
            ? [['nombre' => $unidadMedida, 'equivalencia' => 1]]
            : [
                ['nombre' => $unidadReporte, 'equivalencia' => 1 / $factor],
                ['nombre' => $unidadMedida, 'equivalencia' => 1],
            ];

        foreach ($medidas as $medida) {
            $resMed = $this->guardarOpcionMedida([
                'producto_id' => $productoId,
                'nombre' => $medida['nombre'],
                'equivalencia' => $medida['equivalencia'],
            ]);
            if (empty($resMed['success'])) {
                throw new Exception("Error al guardar opción de medida ({$sku}): " . ($resMed['message'] ?? 'desconocido'));
            }
        }

        // 3 y 4. Precios + Inventario en TODOS los almacenes activos
        $precioMin = floatval($datos['precio_minorista'] ?? 0);
        $precioMay = floatval($datos['precio_mayorista'] ?? 0);
        $precioDis = floatval($datos['precio_distribuidor'] ?? 0);

        $stockCsv = floatval($datos['stock'] ?? 0);
        $stockMinCsv = floatval($datos['stock_minimo'] ?? 0);
        $primerAlmacenId = $almacenesActivos[0];

        foreach ($almacenesActivos as $almacenId) {
            $stmts['precios']->bind_param(
                "iiddd",
                $productoId,
                $almacenId,
                $precioMin,
                $precioMay,
                $precioDis
            );
            if (!$stmts['precios']->execute()) {
                throw new Exception("Error al insertar precios ({$sku}, almacén {$almacenId}): " . $stmts['precios']->error);
            }

            // Si quieres que solo el primer almacén reciba stock del CSV y los demás en 0:
            $stockAlmacen = ($almacenId === $primerAlmacenId) ? $stockCsv : 0.0;
            $minAlmacen = ($almacenId === $primerAlmacenId) ? $stockMinCsv : 0.0;

            $stmts['inv']->bind_param(
                "iidd",
                $almacenId,
                $productoId,
                $stockAlmacen,
                $minAlmacen
            );
            if (!$stmts['inv']->execute()) {
                throw new Exception("Error al insertar inventario ({$sku}, almacén {$almacenId}): " . $stmts['inv']->error);
            }
        }

        return $productoId;
    }

    /**
     * Guarda masivamente productos desde CSV replicando precios_producto e inventario
     * en todos los almacenes activos.
     */
    public function csvProd_guardarMasivoMultiAlmacen(string $rutaArchivo, int $almacenPorDefecto = 0, bool $atomico = true): array
    {
        $resultado = [
            'ok' => false,
            'insertados' => 0,
            'ids' => [],
            'errores' => [],
        ];

        $stmts = [];

        try {
            $productos = $this->csvProd_leerArchivo($rutaArchivo, $almacenPorDefecto);

            if (empty($productos)) {
                $resultado['errores'][] = [
                    'fila' => 0,
                    'sku' => '',
                    'error' => 'El CSV no contiene filas de productos.',
                ];
                return $resultado;
            }

            $almacenesActivos = $this->csvProd_obtenerAlmacenesActivos();
            if (empty($almacenesActivos)) {
                throw new Exception("No existen almacenes activos en la base de datos.");
            }

            $stmts['prod'] = $this->db->prepare("
                INSERT INTO productos (
                    sku, nombre, descripcion, unidad_medida, unidad_reporte,
                    factor_conversion, fiscal_clave_prod, fiscal_clave_unidad,
                    precio_adquisicion, impuesto_iva, categoria_id,  activo
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,  1)
            ");
            $stmts['precios'] = $this->db->prepare("
                INSERT INTO precios_producto (
                    producto_id, almacen_id, precio_minorista, precio_mayorista, precio_distribuidor
                ) VALUES (?, ?, ?, ?, ?)
            ");
            $stmts['inv'] = $this->db->prepare("
                INSERT INTO inventario (
                    almacen_id, producto_id, stock, stock_minimo
                ) VALUES (?, ?, ?, ?)
            ");

            foreach ($stmts as $key => $stmt) {
                if (!$stmt) {
                    throw new Exception("Error prepare ({$key}): " . $this->db->error);
                }
            }

            $this->db->begin_transaction();

            foreach ($productos as $idx => $datos) {
                $fila = $idx + 2;
                $sku = trim((string) ($datos['sku'] ?? ''));

                try {
                    if ($atomico) {
                        $id = $this->csvProd_insertarFilaEnTransaccion($datos, $stmts, $almacenesActivos);
                        $resultado['ids'][] = $id;
                        $resultado['insertados']++;
                    } else {
                        $sp = "csvprod_sp_{$fila}";
                        $this->db->query("SAVEPOINT {$sp}");
                        try {
                            $id = $this->csvProd_insertarFilaEnTransaccion($datos, $stmts, $almacenesActivos);
                            $resultado['ids'][] = $id;
                            $resultado['insertados']++;
                            $this->db->query("RELEASE SAVEPOINT {$sp}");
                        } catch (Exception $eFila) {
                            $this->db->query("ROLLBACK TO SAVEPOINT {$sp}");
                            $resultado['errores'][] = [
                                'fila' => $fila,
                                'sku' => $sku,
                                'error' => $eFila->getMessage(),
                            ];
                        }
                    }
                } catch (Exception $e) {
                    if ($atomico) {
                        throw $e;
                    }
                    $resultado['errores'][] = [
                        'fila' => $fila,
                        'sku' => $sku,
                        'error' => $e->getMessage(),
                    ];
                }
            }

            $this->db->commit();
            $resultado['ok'] = $atomico ? true : ($resultado['insertados'] > 0);
            return $resultado;

        } catch (Exception $e) {
            $this->db->rollback();
            error_log("ERROR csvProd_guardarMasivoMultiAlmacen: " . $e->getMessage());

            $resultado['ok'] = false;
            $resultado['insertados'] = 0;
            $resultado['ids'] = [];
            $resultado['errores'][] = [
                'fila' => 0,
                'sku' => '',
                'error' => $e->getMessage(),
            ];
            return $resultado;

        } finally {
            foreach ($stmts as $stmt) {
                if ($stmt instanceof mysqli_stmt) {
                    $stmt->close();
                }
            }
        }
    }

    public function guardarOpcionMedida($datos)
    {
        $sqlOpcionesMedida = "
            INSERT INTO opciones_de_medida_adicional
            (
                producto_id,
                nombre,
                equivalencia
            )
            VALUES (?, ?, ?)
        ";

        $stmtOpcionesMedida = $this->db->prepare($sqlOpcionesMedida);
        if (!$stmtOpcionesMedida) {
            return [
                'success' => false,
                'message' => 'Error al preparar consulta'
            ];
        }

        $producto_id = intval($datos['producto_id'] ?? 0);
        $nombre = trim($datos['nombre'] ?? '');
        $equivalencia = floatval($datos['equivalencia'] ?? 0);

        if ($producto_id <= 0) {
            return ['success' => false, 'message' => 'Producto inválido'];
        }
        if ($nombre === '') {
            return ['success' => false, 'message' => 'Nombre requerido'];
        }
        if ($equivalencia <= 0) {
            return ['success' => false, 'message' => 'La equivalencia debe ser mayor a 0'];
        }

        $stmtOpcionesMedida->bind_param("isd", $producto_id, $nombre, $equivalencia);

        if ($stmtOpcionesMedida->execute()) {
            return [
                'success' => true,
                'message' => 'Opción de medida registrada',
                'id' => $stmtOpcionesMedida->insert_id
            ];
        }

        return [
            'success' => false,
            'message' => $stmtOpcionesMedida->error
        ];
    }
}
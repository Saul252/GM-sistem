<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas | Sistema</title>
    <link rel="icon" type="image/png" href="/cfsistem/public/assets/logo.png">
    <link rel="shortcut icon" href="/cfsistem/public/assets/logo.ico" type="image/x-icon">
    <?php
    require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <style>
        /* Variables de color para Modo Claro (por defecto) */
        :root {
            --bg-main: #f8fafc;
            --card-bg: #ffffff;
            --card-shadow: rgba(15, 23, 42, 0.08);
            --header-gradient: linear-gradient(135deg, #09b009 0%, #0f2a13 100%);
            --filter-box-bg: #f8fafc;
            --filter-box-border: #e2e8f0;
            --form-label-color: #64748b;
            --table-header-bg: #0f172a;
            --table-header-text: #94a3b8;
            --tooltip-bg: #212529;
            --tooltip-text: #ffffff;
        }

        /* Sobrescritura de variables para Modo Oscuro */
        [data-bs-theme="dark"] {
            --bg-main: #0f172a;
            --card-bg: #1e293b;
            --card-shadow: rgba(0, 0, 0, 0.35);
            --header-gradient: linear-gradient(135deg, #059669 0%, #022c22 100%);
            --filter-box-bg: #0f172a;
            --filter-box-border: #334155;
            --form-label-color: #94a3b8;
            --table-header-bg: #020617;
            --table-header-text: #cbd5e1;
            --tooltip-bg: #020617;
            --tooltip-text: #f8fafc;
        }

        body {
            background-color: var(--bg-main);
            transition: background-color 0.3s ease;
        }

        .main-content {
            padding-top: 45px !important;
            background-color: var(--bg-main) !important;
        }

        .main-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px var(--card-shadow);
            overflow: hidden;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .page-header-gradient {
            background: var(--header-gradient);
            color: #ffffff;
            padding: 1.5rem 2rem;
        }

        .card-filter-box {
            background-color: var(--filter-box-bg);
            border: 1px solid var(--filter-box-border);
            border-radius: 18px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .form-label-custom {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--form-label-color);
            text-transform: uppercase;
        }

        .btn-action-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-action-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #ffffff;
        }

        .table-custom-header {
            background-color: var(--table-header-bg) !important;
            color: var(--table-header-text) !important;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .table-custom-header th {
            background-color: transparent !important;
            color: var(--table-header-text) !important;
            border-bottom: none !important;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .total-badge-card {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 0 28px;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
        }

        .entregado-tooltip {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: help;
        }

        .fixed-top {
            z-index: 1050;
        }

        .tooltip-custom {
            position: absolute;
            bottom: 130%;
            left: 50%;
            transform: translateX(-50%);
            min-width: 240px;
            max-width: 300px;
            padding: .6rem .8rem;
            background: var(--tooltip-bg);
            color: var(--tooltip-text);
            border-radius: .6rem;
            font-size: .82rem;
            line-height: 1.3;
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transition: .2s ease;
            z-index: 9999;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .25);
        }

        .tooltip-custom::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: var(--tooltip-bg) transparent transparent transparent;
        }

        .entregado-tooltip:hover .tooltip-custom {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body>

    <?php renderizarLayout($paginaActual); ?>

    <div class="main-content">
        <div class="main-card">
            <form id="formEditarSolicitud">
                <input type="hidden" id="editar_venta_id" name="cotizacion_id" value="">

                <!-- Encabezado de la Página -->
                <div class="page-header-gradient d-flex justify-content-between align-items-center p-2">
                    <div>
                        <h4 class="fw-bold mb-1 text-white d-flex align-items-center">
                            <i class="bi bi-cart-check-fill me-2 fs-3"></i> Caja Rapida
                        </h4>

                    </div>
                </div>

                <div class="p-4">
                    <!-- Controles y Filtros Principal -->
                    <div class="card-filter-box p-2 mb-2 shadow-sm border-0 rounded-4 ">
                        <div class="row g-3">
                            <!-- 1. Almacén -->
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label text-body-secondary fw-semibold small mb-1">
                                    <i class="bi bi-box-seam me-1 text-primary"></i> Almacén de Cargo
                                </label>
                                <select name="almacen_id_editar" id="almacen_id_editar"
                                    class="form-select border-0 shadow-sm rounded-3 py-2" required>
                                    <?php if (count($almacenes) > 2): ?>
                                        <option value="">-- Seleccione --</option>
                                    <?php endif; ?>
                                    <?php foreach ($almacenes as $a): ?>
                                        <option value="<?= $a['id'] ?>" <?= (isset($_SESSION['almacen_id_defecto']) && (int) $_SESSION['almacen_id_defecto'] === (int) $a['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars(mb_strtoupper($a['nombre'], 'UTF-8')) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 2. Cliente -->
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label text-body-secondary fw-semibold small mb-1">
                                    <i class="bi bi-person me-1 text-primary"></i> Cliente
                                </label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <select name="cliente_id_editar" id="cliente_id_editar"
                                        class="form-select border-0 select2-pagina" required>

                                    </select>
                                    <button class="btn btn-primary-light border-0 px-3" type="button"
                                        onclick="abrirModalNuevoCliente()" title="Nuevo Cliente">
                                        <i class="bi bi-person-plus-fill"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- 3. Vendedor -->
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label text-body-secondary fw-semibold small mb-1">
                                    <i class="bi bi-person-badge me-1 text-primary"></i> Vendedor
                                </label>
                                <select name="select-vendedor1" id="select-vendedor1"
                                    class="form-select border-0 shadow-sm rounded-3 py-2 select2-pagina" required>
                                    <option value="">Seleccionar vendedor...</option>
                                </select>
                            </div>

                            <!-- 4. Añadir Producto -->
                            <div class="col-md-6 col-lg-3">
                                <label class="form-label text-body-secondary fw-semibold small mb-1">
                                    <i class="bi bi-search me-1 text-primary"></i> Añadir Producto
                                </label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <select id="buscadorProductosEditar"
                                        class="form-select select2-pagina border-slate-300">
                                        <option value="">Escribe SKU o nombre...</option>
                                    </select>
                                    <button type="button"
                                        class="btn btn-primary d-flex align-items-center px-3 border-0"
                                        onclick="abrirModalProducto()" title="Agregar nuevo producto">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Artículos -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-2">
                        <div class="table-responsive" style="min-height:400px !important; max-height: 440px;">
                            <table class="table table-hover align-middle mb-0" id="tablaDetalleEditar">
                                <thead class=" border-bottom">
                                    <tr class="text-secondary small fw-bold text-uppercase tracking-wider">

                                        <th class="ps-4 py-3" style="width: 30%;">Producto</th>
                                        <th style="width: 12%;">Existencias</th>
                                        <th style="width: 12%;">Cantidad</th>
                                        <th style="width: 18%;">Presentación</th>
                                        <th style="width: 18%;">Tipo Precio</th>
                                        <th style="width: 12%;">Precio Unit.</th>
                                        <th style="width: 15%;">Total</th>
                                        <th style="width: 5%;" class="text-center pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <!-- Filas dinámicas -->
                                </tbody>
                            </table>

                            <!-- Estado Vacío -->
                            <div id="emptyStateEditar" class="text-center py-5">
                                <div class="avatar-icon-box  text-body-secondary mx-auto mb-3">
                                    <i class="bi bi-cart-x fs-1 text-secondary opacity-50"></i>
                                </div>
                                <h6 class="fw-bold  mb-1">La lista está vacía</h6>
                                <p class="text-body-secondary small mb-0">Busca e incluye artículos a esta venta desde
                                    el panel
                                    superior</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sección Inferior: Pagos, Notas y Total -->
                    <div class="row g-3 align-items-stretch">
                        <!-- Panel Izquierdo: Formas de Pago y Observaciones -->
                        <div class="col-lg-7">
                            <div class="card border-0 shadow-sm rounded-3 h-100 p-3 d-flex flex-column">
                                <h6 class="fw-bold mb-3 d-flex align-items-center" style="font-size:0.9rem;">
                                    <i class="bi bi-credit-card-2-front text-primary me-2"></i> Datos del Pago y
                                    Observaciones
                                </h6>

                                <div class="row g-2 mb-2">
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-body-secondary mb-1"
                                            style="font-size:0.72rem;">Monto Pagado</label>
                                        <div class="input-group input-group-sm">
                                            <span
                                                class="input-group-text bg-success-subtle text-success border-0 fw-bold">$</span>
                                            <input type="number" id="monto_pagar"
                                                class="form-control border-light-subtle fw-bold text-success"
                                                style="font-size:0.95rem;" placeholder="0.0" step="0.01" min="0"
                                                oninput="calcularCambio()"
                                                onkeydown="if(event.key==='Enter'){ event.preventDefault(); calcularCambio(); }"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-body-secondary mb-1"
                                            style="font-size:0.72rem;">Método de Pago</label>
                                        <select id="metodo_pago"
                                            class="form-select form-select-sm border-light-subtle fw-semibold"
                                            onchange="verificarMetodoPago(this.value)">
                                            <option value="Efectivo">💵 Efectivo</option>
                                            <option value="Transferencia">🏦 Transferencia</option>
                                            <option value="Tarjeta">💳 Tarjeta</option>
                                        </select>
                                    </div>

                                    <!-- Cambio compacto, mismo ancho que los inputs -->
                                    <div class="col-12">
                                        <div id="contenedor_cambio"
                                            class="rounded-3 text-center py-2 d-flex flex-column justify-content-center"
                                            style="background: #e1fcef; border: 1px dashed #34c759;">
                                            <span class="text-success fw-bold text-uppercase"
                                                style="font-size:0.58rem; letter-spacing:1px;">Cambio para el
                                                cliente</span>
                                            <h5 class="fw-bold text-success mb-0" id="texto_cambio"
                                                style="font-size:1.1rem;">$0.00</h5>
                                        </div>
                                    </div>
                                </div>

                                <!-- Referencia condicional -->
                                <div class="mb-2" id="contenedorReferencia" style="display:none;">
                                    <label class="form-label small fw-bold text-secondary text-uppercase mb-1"
                                        style="font-size:0.7rem;">Referencia de Transacción</label>
                                    <input type="text" id="inputReferencia"
                                        class="form-control form-control-sm border-light-subtle"
                                        placeholder="Ej. N° de Rastreo / Voucher">
                                </div>

                                <div id="pago_aviso" class="small mb-2 fw-semibold"></div>

                                <!-- Notas: crece para llenar el alto y equilibrar con el panel derecho -->
                                <div class="flex-grow-1 d-flex flex-column">
                                    <label class="form-label small fw-semibold text-body-secondary mb-1"
                                        style="font-size:0.72rem;">Notas / Observaciones</label>
                                    <textarea id="obsVenta"
                                        class="form-control form-control-sm border-light-subtle rounded-3 flex-grow-1"
                                        rows="3"
                                        placeholder="Agrega detalles o instrucciones sobre esta orden..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Derecho: Resumen Total y Finalización -->
                        <div class="col-lg-5">
                            <div
                                class="card border-0 shadow-sm rounded-3 h-100 p-3 bg-gradient-dark d-flex flex-column justify-content-between">

                                <!-- Bloque superior: badge + reiniciar + monto en una sola línea compacta -->
                                <div>
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small flex-shrink-0"
                                            style="font-size:0.68rem;">
                                            <i class="bi bi-receipt me-1"></i> Resumen Final
                                        </span>

                                        <button type="button" onclick="location.reload()"
                                            class="btn btn-outline-dark rounded-pill px-2 py-0 fw-semibold border-white-10 btn-hover-light d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="font-size:0.62rem;">
                                            <i class="bi bi-arrow-clockwise me-1" style="font-size:0.65rem;"></i>
                                            Reiniciar
                                        </button>
                                        <!-- Etiqueta simple -->


                                        <!-- Etiquetas múltiples / ofertas -->
                                        <button type="button" class="btn btn-primary" onclick="verProductosEnOferta()">
                                            <i class="bi bi-tags me-1"></i> Promo
                                        </button>

                                        <div id="costoTotalCompraEditar"
                                            class="fw-black text-success mb-0 tracking-tight lh-1 ms-auto"
                                            style="font-size:1.8rem;">
                                            $0.00
                                        </div>


                                    </div>

                                    <p class="text-success-50 small mb-3 text-uppercase fw-semibold tracking-wider text-end"
                                        style="font-size:0.6rem;">
                                        Monto Total de la Operación
                                    </p>

                                    <input type="hidden" id="totalCotizacionEditar" name="totalCotizacionEditar"
                                        value="0">
                                    <!-- Botón Finalizar Venta anclado al fondo, alineado con el borde inferior izquierdo -->
                                    <div class="pt-2 border-top border-white-10">
                                        <button type="submit" id="botonEnviar"
                                            class="btn btn-success rounded-pill px-3 py-2 fw-bold w-100 shadow d-flex align-items-center justify-content-center text-nowrap"
                                            style="font-size:0.88rem;">
                                            <i class="bi bi-check2-circle me-2" style="font-size:1rem;"></i> Finalizar
                                            Venta
                                        </button>
                                        <button type="button"
                                            class="btn btn-primary d-flex align-items-center gap-2 px-3 border-0"
                                            onclick="abrirModalLeerVale()">
                                            <i class="bi bi-upc-scan"></i> ver
                                        </button>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <div style=" display:none;" class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 1.5rem;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-4 text-secondary"
                        style="font-size: 0.7rem; letter-spacing: 1px;">
                        <i class="bi bi-truck me-2 text-primary"></i>Datos de Despacho
                    </h6>
                    <div class="row g-3">
                        <div style=" display:none;" class="col-md-4">
                            <div class="p-3 rounded-4 ">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">DESPACHADOR RESPONSABLE</label>
                                <select name="chofer_id" id="patio_chofer_id"
                                    class="form-select border-0 bg-transparent shadow-none fw-bold p-0">
                                    <option value="">Seleccione encargado...</option>
                                </select>
                            </div>
                        </div>
                        <div style=" display:none;" class="col-md-4">
                            <div class="p-3 rounded-4 ">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">AYUDANTES (MULTIPLE)</label>
                                <select name="tripulantes[]" id="patio_tripulantes"
                                    class="form-select border-0 bg-transparent shadow-none fw-bold p-0" multiple
                                    style="min-height: 24px;">
                                </select>
                            </div>
                        </div>
                        <div style=" display:none;" class="col-md-4">
                            <div class="p-3 rounded-4 ">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">OBSERVACIONES DE ENTREGA</label>
                                <textarea name="observaciones"
                                    class="form-control border-0 bg-transparent shadow-none p-0 fw-medium" rows="1"
                                    placeholder="Ej. Revisado por cliente..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once __DIR__ . '/egresosComponets/agregarPoductoModal.php'; ?>
    <?php require_once __DIR__ . '/clientes/clientesModal.php'; ?>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php require_once __DIR__ . '/ventasModales/modalIframe.php'; ?>
    <?php require_once __DIR__ . '/ventasModales/valeModal.php'; ?>
    <?php require_once __DIR__ . '/ventasModales/leerValesModal.php'; ?>

    <script>
        function vaciarTablaEditar() {
            // 1. Remueve todas las filas del tbody
            $('#tablaDetalleEditar tbody').empty();
            // 2. Muestra el estado vacío (empty state)
            $('#emptyStateEditar').removeClass('d-none');
            // 3. Recalcula el total enviando null
            calcularTotalSolEditar(null);
        }

        async function recargarProductosEditar() {
            const id = $('#almacen_id_editar').val();
            const $select = $('#buscadorProductosEditar');
            if (!id) return;

            const url = `/cfsistem/app/controllers/accesoController.php?action=obtenerProductosAlmacen&id=${id}`;
            console.log("Consultando URL:", url);

            // 1. Hacemos la petición
            const resp = await fetch(url);
            // 2. Leemos la respuesta como TEXTO plano primero para ver si hay errores de PHP
            const textoServidor = await resp.text();
            console.log("=== RESPUESTA CRUDA DEL SERVIDOR ===");
            console.log(textoServidor);
            // 3. Intentamos convertir a JSON
            let res;
            try {
                res = JSON.parse(textoServidor);
            } catch (errJson) {
                console.error("❌ EL SERVIDOR NO DEVOLVIÓ JSON VÁLIDO. Mira el texto arriba.");
                return;
            }
            console.log("=== JSON DECODIFICADO ===", res);

            if (!res.success) {
                console.error("❌ El PHP devolvió success: false ->", res.message);
                return;
            }

            // 4. Si todo está bien, actualizamos el Select2
            $select.empty();
            $select.append(new Option("Escribe SKU o nombre...", "", true, true));

            if (Array.isArray(res.data)) {
                res.data.forEach(pr => {
                    const nombreUpper = (pr.nombre || '').toUpperCase(); // 🔥 MAYÚSCULAS
                    const skuUpper = (pr.sku || '').toUpperCase();       // 🔥 MAYÚSCULAS
                    const option = new Option(`[${skuUpper}] ${nombreUpper}`, pr.producto_id, false, false);

                    $(option).attr({
                        'data-nombre': nombreUpper,
                        'data-medidas': JSON.stringify(pr.medidas_adicionales || []),
                        'data-sku': skuUpper,
                        'data-um': pr.unidad_medida || '',
                        'data-ur': pr.unidad_reporte || '',
                        'data-premin': pr.precio_minorista || 0,
                        'data-premat': pr.precio_mayorista || 0,
                        'data-predis': pr.precio_distribuidor || 0,
                        'data-factor': pr.factor_conversion || 1,
                        'data-stock': pr.stock || 1
                    });
                    $select.append(option);
                });
            }

            // Notificar a Select2 del cambio
            $select.trigger('change.select2');
        }



        const URL_CONTROLADOR_EDITAR = '/cfsistem/app/controllers/cotizacionesController.php';
        let total_inicial = 0;
        let cliente_nombre = '';
        let dataEdicion = null;
        let recalculandoFilaEditar = false;

        // 1. Buscador de productos (sin dropdownParent por el overflow-hidden)
        $('#buscadorProductosEditar').select2({ theme: 'bootstrap-5' });
        // 2. Select de vendedor
        $('#select-vendedor1').select2({ theme: 'bootstrap-5' });
        // 3. Cualquier OTRO .select2-pagina que NO sean los dos anteriores
        $('.select2-pagina').not('#buscadorProductosEditar, #select-vendedor1').each(function () {
            $(this).select2({ theme: 'bootstrap-5' });
        });

        $(document).ready(async function () {
            try {
                await cargarVendedores3();
                await cargarClientes();
            } catch (error) {
                console.error("Error en inicialización:", error);
            }
        });

        // =====================================================
        // CARGAR VENDEDORES
        // =====================================================
        async function cargarVendedores3(vendedor_id = null) {
            const select = document.getElementById('select-vendedor1');
            if (!select) return;

            // ID del usuario desde la sesión de PHP
            const idUsuarioSesion = "<?= $_SESSION['usuario_id'] ?? '' ?>";

            try {
                const url = '/cfsistem/app/controllers/accesoController.php?action=obtenerUsuarios';
                const respuesta = await fetch(url);
                if (!respuesta.ok) throw new Error('Error en la respuesta del servidor');

                const resultado = await respuesta.json();

                if (resultado.success && Array.isArray(resultado.data)) {
                    resultado.data.forEach(usuario => {
                        const opcion = document.createElement('option');
                        opcion.value = usuario.id;
                        opcion.textContent = `${usuario.nombre}`.toUpperCase();
                        select.appendChild(opcion);
                    });

                    // Prioridad:
                    // 1. vendedor_id (si se recibe explícitamente en la función)
                    // 2. idUsuarioSesion (ID guardado en la sesión de PHP)
                    const valorASeleccionar = vendedor_id || idUsuarioSesion;
                    if (valorASeleccionar) {
                        $('#select-vendedor1').val(valorASeleccionar).trigger('change.select2');
                    }
                } else {
                    select.innerHTML = '<option value="">No se pudieron cargar los usuarios</option>';
                }
            } catch (error) {
                select.innerHTML = '<option value="">Error al cargar la lista</option>';
                console.error('Error al ejecutar cargarVendedores3:', error);
            }
        }

        async function cargarClientes() {
            console.log("cargo clientes");
            const almacenId = $('#almacen_id_editar').val();
            const select = document.getElementById('cliente_id_editar');
            if (!select) return;

            try {
                const url = '/cfsistem/app/controllers/accesoController.php?action=obtenerClientes';
                const respuesta = await fetch(url);
                if (!respuesta.ok) throw new Error('Error en la respuesta del servidor');

                const resultado = await respuesta.json();
                console.log(resultado);

                if (resultado.success && Array.isArray(resultado.data)) {
                    // FILTRADO
                    const clientesFiltrados = resultado.data.filter(cliente => {
                        const nombreNorm = String(cliente.nombre_comercial || '').toLowerCase().trim();
                        const esPublicoGeneral = nombreNorm.includes('publico en general') || nombreNorm.includes('público en general');
                        if (esPublicoGeneral) return cliente.almacen_id == almacenId;
                        return true;
                    });

                    // 🔥 Construir opciones con data-* forzados a string
                    const fragment = document.createDocumentFragment();
                    const first = document.createElement('option');
                    first.value = '';
                    first.textContent = '-- Seleccione un cliente --';
                    fragment.appendChild(first);

                    clientesFiltrados.forEach(cliente => {
                        const opcion = document.createElement('option');
                        opcion.value = cliente.id;
                        opcion.textContent = String(cliente.nombre_comercial || '').toUpperCase();
                        opcion.dataset.nombre = String(cliente.nombre_comercial || '');
                        opcion.dataset.razonSocial = String(cliente.razon_social || '');
                        opcion.dataset.contacto = String(cliente.contacto || '');
                        fragment.appendChild(opcion);
                    });

                    select.replaceChildren(fragment);

                    // 🔥 Destruir Select2 si existe
                    if ($(select).hasClass('select2-hidden-accessible')) {
                        $(select).select2('destroy');
                    }

                    // 🔥 Inicializar Select2 con matcher personalizado
                    $(select).select2({
                        theme: 'bootstrap-5',
                        width: 'resolve',
                        matcher: function (params, data) {
                            if (!params.term || params.term.trim() === '') return data;
                            const term = String(params.term).toLowerCase().trim();
                            const text = String(data.text || '').toLowerCase();
                            const $el = $(data.element);
                            const razonSocial = String($el.data('razonSocial') || '').toLowerCase();
                            const contacto = String($el.data('contacto') || '').toLowerCase();
                            if (text.includes(term) || razonSocial.includes(term) || contacto.includes(term)) return data;
                            return null;
                        },
                        templateResult: function (state) {
                            if (!state.id) return state.text;
                            const $opt = $(state.element);
                            const nombre = String($opt.data('nombre') || state.text || '');
                            const razonSocial = String($opt.data('razonSocial') || '');
                            const contacto = String($opt.data('contacto') || '');
                            if (!razonSocial && !contacto) {
                                return $(`<span class="fw-semibold">${nombre.toUpperCase()}</span>`);
                            }
                            return $(`
                            <div class="d-flex flex-column">
                                <span class="fw-semibold">${nombre.toUpperCase()}</span>
                                <div class="d-flex justify-content-between align-items-center gap-2 mt-1">
                                    <small class="text-truncate" style="max-width:65%;">${razonSocial.toUpperCase()}</small>
                                    <small class="fw-semibold text-nowrap">${contacto ? `👤 ${contacto.toUpperCase()}` : ''}</small>
                                </div>
                            </div>
                        `);
                        },
                        templateSelection: function (state) {
                            if (!state.id) return state.text;
                            const nombre = String($(state.element).data('nombre') || state.text || '');
                            return nombre.toUpperCase();
                        }
                    });
                } else {
                    select.innerHTML = '<option value="">No se pudieron cargar los usuarios</option>';
                    $(select).trigger('change.select2');
                }
            } catch (error) {
                select.innerHTML = '<option value="">Error al cargar la lista</option>';
                $(select).trigger('change.select2');
                console.error('Error al ejecutar cargarClientes:', error);
            }
        }

        // =====================================================
        // CALCULAR TOTAL EDITAR
        // =====================================================
        function calcularTotalSolEditar(input) {
            if (recalculandoFilaEditar) return;
            recalculandoFilaEditar = true;

            try {
                const fila = input ? input.closest('tr') : null;
                if (fila) {
                    const cantidad = parseFloat(fila.querySelector('.cantidad-editar')?.value) || 0;
                    const precioUnitarioOriginal = parseFloat(fila.querySelector('.precio-unitario-editar')?.value) || 0;
                    const precioTotal = cantidad * precioUnitarioOriginal;
                    fila.querySelector('.precio-total-editar').value = precioTotal.toFixed(2);
                }

                // SUMA GENERAL
                let totalCompraEditar = 0;
                document.querySelectorAll('#tablaDetalleEditar .precio-total-editar').forEach(el => {
                    totalCompraEditar += parseFloat(el.value) || 0;
                });

                document.getElementById('costoTotalCompraEditar').textContent = totalCompraEditar.toLocaleString('es-MX', {
                    style: 'currency',
                    currency: 'MXN'
                });
                document.getElementById('totalCotizacionEditar').value = totalCompraEditar.toFixed(2);
                calcularCambio();
            } finally {
                recalculandoFilaEditar = false;
            }
        }

        // =====================================================
        // EVENTO SELECT2: AGREGAR PRODUCTO
        // =====================================================
        $('#buscadorProductosEditar').on('select2:select', function (e) {
            const d = e.params.data.element.dataset;
            const id = $(this).val();

            if ($(`#filaEditar-${id}`).length) {
                Swal.fire('Aviso', 'El producto ya está en la lista', 'info');
                return;
            }

            $('#emptyStateEditar').addClass('d-none');
            const medidas = JSON.parse(d.medidas || '[]');

            let opcionesUnidad = ``;
            medidas.forEach(m => {
                opcionesUnidad += `<option value="${m.id}" data-equivalencia="${m.equivalencia}" data-medida-id="${m.id}">${m.nombre}</option>`;
            });

            const preMin = parseFloat(d.premin) || 0;
            const preMat = parseFloat(d.premat) || 0;
            const preDis = parseFloat(d.predis) || 0;
            const factor = parseFloat(d.factor) || 1;

            $('#tablaDetalleEditar tbody').append(`
            <tr id="filaEditar-${id}">
                <td><b>${d.nombre}</b> <small class="text-body-secondary text-truncate" style="font-size:0.75em;">[${d.sku}]</small></td>
                <td class="ps-4">
                    <input type="hidden" name="itemsEditar[${id}][exis]" class="cantidad-exis" value="${d.stock}" min="0.01" required>
                    <span>${d.stock / d.factor}</span>
                    <b> ${d.ur}</b>
                </td>
                <td>
                    <input type="number" name="itemsEditar[${id}][cant]" class="form-control cantidad-editar" step="0.01" value="1" min="0.01" required
                        onkeydown="if(event.key==='Enter'){ event.preventDefault(); $('#buscadorProductosEditar').select2('open'); }"
                        oninput="actualizarEquivalencia(this);calcularTotalSolEditar(this)" required>
                    <input type="hidden" name="itemsEditar[${id}][equivalencia]" class="form-control equivalencia" value="1">
                </td>
                <td>
                    <select name="itemsEditar[${id}][unidad]" class="form-select unidad-select-editar"
                        onchange="actualizarEquivalencia(this);calcularPrecioSugeridoEditar(this)">
                        ${opcionesUnidad}
                    </select>
                </td>
                <td>
                    <select name="itemsEditar[${id}][tipoPrecio]" class="form-select tipoPrecio-select-editar"
                        onchange="calcularPrecioSugeridoEditar(this)" required>
                        <option value="minorista" data-precio="${preMin}">Min $${(preMin * factor).toFixed(2)} x ${d.ur}</option>
                        <option value="mayorista" data-precio="${preMat}">May $${(preMat * factor).toFixed(2)} x ${d.ur}</option>
                        <option value="distribuidor" data-precio="${preDis}">Dis $${(preDis * factor).toFixed(2)} x ${d.ur}</option>
                    </select>
                </td>
                <td>
                    <input type="number" lang="en-US" name="itemsEditar[${id}][precioUnitario]" class="form-control precio-unitario-editar"
                        step="0.01" min="0.01" placeholder="0.00" required
                        onkeydown="if(event.key==='Enter'){ event.preventDefault(); $('#buscadorProductosEditar').select2('open'); }"
                        oninput="calcularTotalSolEditar(this)">
                </td>
                <td style="min-width:140px;">
                    <input type="number" lang="en-US" name="itemsEditar[${id}][precio]" class="form-control precio-total-editar fw-bold text-success"
                        step="0.01" min="0" placeholder="0.00"
                        onkeydown="if(event.key==='Enter'){ event.preventDefault(); $('#buscadorProductosEditar').select2('open'); }"
                        oninput="calcularTotalSolEditar(this)" style="font-size:1.1rem; height:40px;">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-link text-danger p-0" onclick="quitarFilaEditar('${id}')">
                        <i class="bi bi-trash fs-5"></i>
                    </button>
                </td>
            </tr>
        `);

            // 🔥 Disparar el cálculo de precio sugerido al agregar el producto
            const $fila = $(`#filaEditar-${id}`);
            // Opcional: fijar "minorista" por defecto (descomenta si lo quieres)
            // $fila.find('.tipoPrecio-select-editar').val('minorista');

            const $selectTipoPrecio = $fila.find('.tipoPrecio-select-editar')[0];
            if ($selectTipoPrecio && typeof calcularPrecioSugeridoEditar === 'function') {
                calcularPrecioSugeridoEditar($selectTipoPrecio);
            }

            $(this).val(null).trigger('change');

            // ✅ Enfocar y seleccionar el input de cantidad de la fila recién agregada
            setTimeout(() => {
                $(`#filaEditar-${id} .cantidad-editar`).focus().select();
            }, 0);
        });

        function validarExistencias(fila, cantidad, equivalencia, existencias) {
            const maximoPermitido = existencias / equivalencia;
            const soli = cantidad * equivalencia;
            console.log(cantidad, equivalencia, existencias);
            console.log(soli, maximoPermitido);

            if (soli > existencias) {
                fila.find('.cantidad-editar').val(maximoPermitido.toFixed(4));
                Swal.fire({
                    icon: 'warning',
                    title: 'Existencias insuficientes',
                    text: `Solo hay ${maximoPermitido.toFixed(4)} unidades disponibles.`
                });
                return maximoPermitido;
            }
            return cantidad;
        }

        function actualizarEquivalencia(input) {
            const fila = $(input).closest('tr');
            const cantidad = parseFloat(fila.find('.cantidad-editar').val()) || 0;
            const existencias = parseFloat(fila.find('.cantidad-exis').val()) || 0;
            const unidad = fila.find('.unidad-select-editar').val();

            // Todavía no se eligió una unidad
            if (!unidad || unidad == "0") return;

            let equivalencia = parseFloat(
                fila.find('.unidad-select-editar option:selected').data('equivalencia')
            );
            if (isNaN(equivalencia) || equivalencia <= 0) return;

            // Obtener la equivalencia inversa
            equivalencia = 1 / equivalencia;

            // Solo redondear si es >= 1 y está muy cerca de un entero
            if (equivalencia >= 1 && Math.abs(equivalencia - Math.round(equivalencia)) <= 0.00001) {
                equivalencia = Math.round(equivalencia);
            }

            // Guardar el valor que se enviará
            fila.find('.equivalencia').val(equivalencia);
            validarExistencias(fila, cantidad, equivalencia, existencias);
            calcularTotalSolEditar(input);
        }

        function calcularPrecioSugeridoEditar(select) {
            const fila = select.closest('tr');
            const inputPrecio = fila.querySelector('.precio-unitario-editar');
            const unidadSelect = fila.querySelector('.unidad-select-editar');
            const tipoSelect = fila.querySelector('.tipoPrecio-select-editar');
            const inputtotal = fila.querySelector('.precio-total-editar');

            const unidadOption = unidadSelect.options[unidadSelect.selectedIndex];
            const tipoOption = tipoSelect.options[tipoSelect.selectedIndex];

            const equivalencia = Number(unidadOption?.dataset.equivalencia || 1);
            const precioBase = Number(tipoOption?.dataset.precio || 0);

            const sugerido = equivalencia > 0 ? (precioBase / equivalencia) : precioBase;
            inputPrecio.value = sugerido.toFixed(2);

            const cantidad = parseFloat(fila.querySelector('.cantidad-editar')?.value) || 0;
            inputtotal.value = (sugerido * cantidad).toFixed(2);

            calcularTotalSolEditar(null);
        }

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('precio-unitario-editar')) {
                e.target.dataset.editado = "1";
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            // 1. Cargas iniciales
            recargarProductosEditar();
            cargarPersonalDespacho();
            cargarClientes();
            vaciarTablaEditar();

            // 2. Manejo del select de almacén
            const selectAlmacen = document.getElementById('almacen_id_editar');
            if (selectAlmacen) {
                selectAlmacen.addEventListener('change', function () {
                    const almacenId = this.value;
                    if (!almacenId) {
                        console.log('Se deseleccionó el almacén');
                        return;
                    }
                    console.log(`Almacén cambiado a ID: ${almacenId} - ${this.options[this.selectedIndex].text}`);
                    // Ejecución de funciones
                    recargarProductosEditar();
                    cargarPersonalDespacho();
                    cargarClientes();
                    vaciarTablaEditar();
                });
            }
        });

        function verificarMetodoPago(metodo) {
            const contenedor = document.getElementById('contenedorReferencia');
            const contenedorcambio = document.getElementById('contenedor_cambio');
            const input = document.getElementById('inputReferencia');
            if (!contenedor || !input) return;

            if (metodo === 'Tarjeta' || metodo === 'Transferencia') {
                if (metodo == 'Tarjeta') {
                    contenedor.style.display = 'block';
                    input.required = false;
                    const totalVenta = parseFloat($('#totalCotizacionEditar').val()) || 0;
                    $('#monto_pagar').val(totalVenta);
                    contenedorcambio.classList.add('d-none');
                    calcularCambio();
                } else {
                    contenedor.style.display = 'block';
                    input.required = true;
                    const totalVenta = parseFloat($('#totalCotizacionEditar').val()) || 0;
                    $('#monto_pagar').val(totalVenta);
                    contenedorcambio.classList.add('d-none');
                    calcularCambio();
                }
            } else {
                contenedor.style.display = 'none';
                input.required = false;
                input.value = '';
                contenedorcambio.classList.remove('d-none');
                calcularCambio();
            }
        }

        // =====================================================
        // GUARDAR ACTUALIZACIÓN (SUBMIT FORM)
        // =====================================================
        $('#formEditarSolicitud').on('submit', async function (e) {
            e.preventDefault();

            if (!$('#tablaDetalleEditar tbody tr').length) {
                Swal.fire('Error', 'Agregue al menos un producto a la venta', 'warning');
                return;
            }

            const $btnFinalizar = $(this).find('button[type="submit"]');
            $btnFinalizar.prop('disabled', true);

            const totalVenta = parseFloat($('#totalCotizacionEditar').val()) || 0;
            const montoPagado = parseFloat($('#monto_pagar').val()) || 0; // Dinero real recibido para cobro/cambio

            // VALIDACIÓN: Verificar que el dinero recibido cubra el total
            if (montoPagado < totalVenta) {
                Swal.fire({
                    title: 'Monto insuficiente',
                    text: `No es posible continuar por el monto ingresado ($${montoPagado.toFixed(2)}). Debe ser igual o mayor al total ($${totalVenta.toFixed(2)}).`,
                    icon: 'warning',
                    customClass: { popup: 'rounded-4 bg-body text-body' }
                });
                $btnFinalizar.prop('disabled', false); // Rehabilitar el botón
                return; // Detener la ejecución
            }

            const payload = {
                accion: 'guardar_venta',
                id_cliente: $('#cliente_id_editar').val(),
                id_vendedor: $('#select-vendedor1').val(),
                monto_pagado: montoPagado,
                monto_usado_favor: 0,
                total_venta: totalVenta,
                almacen_id: $('#almacen_id_editar').val(),
                metodo_pago: $('#metodo_pago').val(),
                referencia: $('#inputReferencia').val(),
                observaciones: $('#obsVenta').val(),
                usar_saldo_favor: 0,
                chofer_id: parseInt(document.getElementById('patio_chofer_id').value) || 0,
                tripulantes: $('#patio_tripulantes').val() || [], // Array de IDs de ayudantes
                observaciones_entrega: document.querySelector('textarea[name="observaciones"]')?.value || 'Entrega en Patio',
                carrito: []
            };

            $('#tablaDetalleEditar tbody tr').each(function () {
                const fila = $(this);
                const id = fila.attr('id').replace('filaEditar-', '');
                const unidadSelect = fila.find('.unidad-select-editar option:selected');
                const tipoPrecioSelect = fila.find('.tipoPrecio-select-editar option:selected');
                let cantidadInicial = parseFloat(fila.find('.cantidad-editar').val()) || 0;
                let equivalencia = parseFloat(fila.find('.equivalencia').val()) || 1;

                let cantidadT = (cantidadInicial * equivalencia);
                let cantidadTotal = (cantidadT % 1 > 0) ? cantidadT.toFixed(2) : cantidadT;

                payload.carrito.push({
                    producto_id: id,
                    almacen_id: $('#almacen_id_editar').val(),
                    cantidad: cantidadTotal,
                    unidad_base: unidadSelect.val(),
                    entrega_hoy: cantidadTotal,
                    idunidadMedida: unidadSelect.data('medida-id'),
                    unidadEquivalencia: unidadSelect.data('equivalencia'),
                    tipo_precio: tipoPrecioSelect.val(),
                    precio_unitario: fila.find('.precio-unitario-editar').val(),
                    subtotal: fila.find('.precio-total-editar').val()
                });
            });

            Swal.fire({
                title: 'Actualizando venta...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const resp = await fetch(`/cfsistem/app/controllers/cajaRapidaController.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const res = await resp.json();

                if (res.status === 'success') {
                    const tieneDeuda = payload.monto_pagado < payload.total_venta;
                    const esEntregaTotal = (res.total_entregado ?? 0) >= (res.total_pedido ?? 0);
                    const iconoFinal = esEntregaTotal ? 'success' : 'warning';

                    let htmlExtra = `<p class="mb-2">Folio: <span class="badge bg-body-secondary text-body border">${res.folio || 'N/A'}</span></p>`;
                    if (tieneDeuda) {
                        htmlExtra += `
                <div class="alert alert-danger py-1 px-2 border-0 mb-2" style="font-size:0.75rem; border-radius:10px;">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> Saldo pendiente registrado en cuenta
                </div>`;
                    }

                    // Calcular cambio para mostrarlo en el SweetAlert final de éxito si aplica
                    const cambio = montoPagado - totalVenta;
                    let htmlCambio = cambio > 0
                        ? `<div class="alert bg-success-subtle text-success border-0 fw-bold py-2 mb-3" style="border-radius:12px; font-size:1rem;">
                Cambio a entregar: $${cambio.toFixed(2)}
               </div>`
                        : '';

                    Swal.fire({
                        title: esEntregaTotal ? '¡Venta Exitosa!' : 'Entrega Parcial Registrada',
                        html: `
                <div class="alert bg-body-tertiary border-0 small text-start py-2 mb-2" style="border-radius:12px;">
                    ${res.message || 'Operación realizada correctamente.'}
                </div>
                ${htmlCambio}
                ${htmlExtra}
                <p class="text-body-secondary small mb-0">¿Deseas imprimir el comprobante?</p>
            `,
                        icon: iconoFinal,
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: '<i class="bi bi-receipt"></i> Ticket Termico',
                        denyButtonText: '<i class="bi bi-receipt"></i> Remision',
                        cancelButtonText: 'Cerrar',
                        confirmButtonColor: '#34c759',
                        denyButtonColor: '#5856d6',
                        customClass: { popup: 'rounded-4 border-0 shadow-lg bg-body text-body' }
                    }).then(async (result) => {
                        let url = '', titulo = '', tipo = 'normal';

                        if (result.isConfirmed) {
                            url = `/cfsistem/app/backend/ventas/ticket_venta.php?id=${res.id_venta}`;
                            titulo = 'Ticket Térmico';
                            tipo = 'ticket';
                        } else if (result.isDenied) {
                            url = `/cfsistem/app/backend/ventas/ticketFormal.php?id=${res.id_venta}`;
                            titulo = 'Remisión';
                        }

                        if (url !== '') {
                            VisorCP.abrir(url, titulo, {
                                tipo,
                                alCerrar: async () => {
                                    if (typeof abrirModalCrearVale === 'function') {
                                        await abrirModalCrearVale(res);
                                    }

                                }
                            });
                        } else {
                            if (typeof abrirModalCrearVale === 'function') {
                                await abrirModalCrearVale(res);
                            }

                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: res.message || 'Error desconocido',
                        icon: 'error',
                        customClass: { popup: 'rounded-4 bg-body text-body' }
                    });
                    $btnFinalizar.prop('disabled', false);
                }
            } catch (e) {
                console.error(e);
                Swal.fire('Error', 'Fallo de conexión con el servidor', 'error');
                $btnFinalizar.prop('disabled', false);
            }
        });
        // =====================================================
        // ELIMINAR FILA
        // =====================================================
        function quitarFilaEditar(id) {
            $(`#filaEditar-${id}`).remove();
            if (!$('#tablaDetalleEditar tbody tr').length) {
                $('#emptyStateEditar').removeClass('d-none');
            }
            calcularTotalSolEditar(null);
        }

        // =====================================================
        // GESTIÓN DE SALDOS Y EGRESOS
        // =====================================================
        function mostrarModalSaldo() {
            let total = parseFloat($('#totalCotizacionEditar').val()) || 0;
            const diferencia = total_inicial - total;

            $('#txtTotalOriginal').text(total_inicial.toFixed(2));
            $('#txtNuevoTotal').text(total.toFixed(2));
            $('#txtDiferencia').text(diferencia.toFixed(2));

            const elemModal = document.getElementById('modalSaldoFavor');
            if (elemModal) new bootstrap.Modal(elemModal).show();
        }

        $('#btnSaldoFavor').click(async function () {
            const elemModal = document.getElementById('modalSaldoFavor');
            if (elemModal) {
                const modalInst = bootstrap.Modal.getInstance(elemModal);
                if (modalInst) modalInst.hide();
            }

            try {
                const id = $('#editar_venta_id').val();
                const cliente = $('#cliente_id_editar').val();
                const total = parseFloat($('#totalCotizacionEditar').val()) || 0;
                const diferencia = total_inicial - total;

                const fd = new FormData();
                fd.append('venta_id', id);
                fd.append('cliente_id', cliente);
                fd.append('diferencia', diferencia);

                const resp = await fetch(
                    '/cfsistem/app/controllers/editarVentaController.php?action=guardarComoABono',
                    { method: 'POST', body: fd }
                );
                const res = await resp.json();

                if (!res.success && res.status !== 'success') throw new Error(res.message);

                await Swal.fire({
                    icon: 'success',
                    title: 'Saldo aplicado',
                    text: res.message || 'El saldo a favor fue registrado correctamente.'
                });
                window.location.reload();
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Error', text: e.message });
            }
        });

        async function guardarComoGastoSalidadeDinero() {
            try {
                const respFolio = await fetch('/cfsistem/app/controllers/egresosController.php?action=getSiguienteFolioGasto');
                const folioRes = await respFolio.json();
                if (!folioRes.success) throw new Error("No fue posible obtener el folio.");

                const folio = folioRes.folio;
                const id = $('#editar_venta_id').val();
                const total = parseFloat($('#totalCotizacionEditar').val()) || 0;
                const diferencia = total_inicial - total;
                const observaciones = `SALIDA DE DINERO POR EDICIÓN DE VENTA ${id}`;
                const fecha = new Date().toISOString().split('T')[0];

                const fd = new FormData();
                fd.append('folio', folio);
                fd.append('monto', diferencia);
                fd.append('fecha', fecha);
                fd.append('observaciones', observaciones);
                fd.append('venta_id', id);

                const resp = await fetch('/cfsistem/app/controllers/egresosController.php?action=guardarSalidaDinero', {
                    method: 'POST',
                    body: fd
                });
                const res = await resp.json();

                if (res.success || res.status === 'success') {
                    await Swal.fire('Éxito', 'Salida de dinero registrada correctamente.', 'success');
                    window.location.reload();
                } else {
                    throw new Error(res.message || 'Error al procesar el egreso');
                }
            } catch (e) {
                Swal.fire('Error', e.message, 'error');
            }
        }

        async function cargarPersonalDespacho() {
            const alm = $('#almacen_id_editar').val();
            const selectC = $('#patio_chofer_id');
            const selectT = $('#patio_tripulantes');
            if (!selectC.length) return;

            selectC.empty().append('<option value="">Cargando personal...</option>');
            selectT.empty();

            try {
                const response = await fetch(
                    `/cfsistem/app/controllers/cajaRapidaController.php?action=get_recursos_sucursal&almacen_id=${alm}`
                );
                const res = await response.json();
                console.log(res);

                if (res.success && res.choferes) {
                    selectC.empty();
                    selectT.empty();

                    // 🔥 CARGAR PERSONAL
                    res.choferes.forEach((persona) => {
                        const option = `<option value="${persona.id}">${persona.nombre}</option>`;
                        selectC.append(option);
                        selectT.append(option);
                    });

                    // 🔥 AUTOSELECCIONAR PRIMER CHOFER
                    if (res.choferes.length > 0) {
                        const primerId = res.choferes[0].id;
                        selectC.val(primerId).trigger('change');
                    }

                    // 🔥 FILTRAR TRIPULANTES
                    selectC.off('change').on('change', function () {
                        const seleccionadoId = $(this).val();
                        // 🔥 reset
                        selectT.find('option').show().prop('disabled', false);
                        if (seleccionadoId) {
                            // 🔥 ocultar encargado
                            selectT.find(`option[value="${seleccionadoId}"]`).hide().prop('disabled', true);
                            // 🔥 quitar selección si coincide
                            if (selectT.val() == seleccionadoId) selectT.val(null).trigger('change');
                        }
                    });

                    // 🔥 ejecutar filtro inicial
                    selectC.trigger('change');
                    console.log(`Personal cargado para almacén ${alm}`);
                } else {
                    throw new Error(res.message || 'No se encontró personal');
                }
            } catch (e) {
                console.error("Error en cargarPersonalDespacho:", e);
                selectC.empty().append('<option value="">Error al cargar personal</option>');
            }
        }

        function calcularCambio() {
            let metodo = $('#metodo_pago').val();
            // Convertimos ambos valores explícitamente a número
            const totalVenta = parseFloat($('#totalCotizacionEditar').val()) || 0;
            const efectivo = parseFloat(document.getElementById('monto_pagar').value) || 0;

            const contenedor = document.getElementById('contenedor_cambio');
            const textoCambio = document.getElementById('texto_cambio');
            let boton = $('#botonEnviar');

            if (metodo === 'Efectivo') {
                contenedor.classList.remove('d-none');
                // Evaluamos si el efectivo entregado cubre el total
                const cambio = efectivo - totalVenta;

                if (efectivo <= 0 || cambio < 0) {
                    // Si no ha ingresado dinero o le falta
                    textoCambio.classList.remove('text-success');
                    textoCambio.classList.add('text-danger');
                    textoCambio.innerText = efectivo <= 0
                        ? `Ingrese el monto a pagar`
                        : `Faltan: $${Math.abs(cambio).toFixed(2)}`;
                    // Ocultar botón por pago insuficiente
                    boton.addClass('d-none');
                } else {
                    // Si el cambio es 0 o mayor (pago completo)
                    textoCambio.classList.remove('text-danger');
                    textoCambio.classList.add('text-success');
                    textoCambio.innerText = `Cambio: $${cambio.toFixed(2)}`;
                    // Mostrar botón
                    boton.removeClass('d-none');
                }
            } else {
                // Si es otro método de pago (Tarjeta, Transferencia, etc.)
                contenedor.classList.add('d-none');
                document.getElementById('monto_pagar').value = totalVenta;
                // Nos aseguramos de que el botón esté visible
                boton.removeClass('d-none');
            }
        }
    </script>
    <!-- MODAL LISTADO DE OFERTAS -->
    <div class="modal fade" id="modalListaOfertas" tabindex="-1" aria-labelledby="modalListaOfertasLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalListaOfertasLabel">
                        <i class="fas fa-tags text-primary me-2"></i>Productos en Oferta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body px-4 pb-4">
                    <div class="table-responsive border rounded-3">
                        <table class="table table-sm table-hover align-middle mb-0" id="tablaModalOfertas">
                            <thead class="small text-body-secondary text-uppercase bg-body-tertiary">
                                <tr>
                                    <th class="ps-3 py-2">ID</th>
                                    <th class="py-2">Producto</th>
                                    <th class="text-end py-2">Descuento</th>
                                    <th class="text-end pe-3 py-2">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyModalOfertas">
                                <tr>
                                    <td colspan="4" class="text-center text-body-secondary py-4">Cargando...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        /**
     * Consulta la lista de ofertas al backend y abre un modal mostrando todas.
     * @param {string} termino Opcional: filtra ofertas si se pasa un texto.
     */
        async function verProductosEnOferta(termino = '') {
            const modalEl = document.getElementById('modalListaOfertas');
            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            const tbody = document.getElementById('tbodyModalOfertas');

            tbody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center text-body-secondary py-4">
                <i class="fas fa-spinner fa-spin me-2"></i>Consultando ofertas...
            </td>
        </tr>`;

            modalInstance.show();

            try {
                const q = (termino || '').trim();
                const url = q !== ''
                    ? `/cfsistem/app/controllers/ofertasController.php?action=buscar&q=${encodeURIComponent(q)}`
                    : `/cfsistem/app/controllers/ofertasController.php?action=listar`;

                const resp = await fetch(url);
                const res = await resp.json();

                const lista = (res.success && Array.isArray(res.data)) ? res.data : [];

                if (lista.length === 0) {
                    tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-body-secondary py-4">
                        No hay productos en oferta registrados.
                    </td>
                </tr>`;
                    return;
                }

                tbody.innerHTML = lista.map(item => {
                    const nombreProd = item.producto
                        ? `<strong>${item.producto}</strong> <small class="text-body-secondary">(ID: ${item.producto_id})</small>`
                        : `Producto ID: ${item.producto_id}`;

                    return `
                <tr>
                    <td class="ps-3 font-monospace">${item.id}</td>
                    <td>${nombreProd}</td>
                    <td class="text-end fw-semibold text-success">$${parseFloat(item.descuento || 0).toFixed(2)}</td>
                    <td class="text-end pe-3 fw-bold">${parseFloat(item.cantidad || 0)}</td>
                </tr>`;
                }).join('');
            } catch (err) {
                console.error('Error al obtener ofertas:', err);
                tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-danger py-4">
                    Error al cargar las ofertas.
                </td>
            </tr>`;
            }
        }
    </script>
</body>

</html>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas | Sistema</title>
    <link rel="icon" type="image/png" href="/cfsistem/public/assets/logo.png">

    <link rel="shortcut icon" href="/cfsistem/public/assets/logo.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>

    <style>
        /* ============================================================
       BASE
       ============================================================ */
        :root {
            --sidebar-width: 250px;
            --surface-radius: 14px;
            --surface-border: var(--bs-border-color-translucent);
            --shadow-soft: 0 1px 2px rgba(0, 0, 0, .04), 0 4px 16px rgba(0, 0, 0, .04);
        }

        [data-bs-theme="dark"] {
            --surface-border: rgba(255, 255, 255, .08);
            --shadow-soft: 0 1px 2px rgba(0, 0, 0, .4), 0 4px 16px rgba(0, 0, 0, .3);
        }

        body {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            overflow-x: hidden;
            padding-top: 20px;
            /* ❌ eliminado text-transform: uppercase !important */
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: all .3s;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        /* ============================================================
       TABLA — superficie adaptativa
       ============================================================ */
        .scroll-table {
            background: var(--bs-body-bg);
            border: 1px solid var(--surface-border);
            border-radius: var(--surface-radius);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        #tablaVentas {
            --bs-table-bg: transparent;
            --bs-table-color: var(--bs-body-color);
            margin: 0;
        }

        #tablaVentas thead.sticky-top th {
            background-color: var(--bs-tertiary-bg);
            color: var(--bs-secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: .68rem;
            padding: 14px 12px;
            border: none;
            border-bottom: 1px solid var(--surface-border);
            white-space: nowrap;
        }

        #tablaVentas tbody tr {
            transition: background-color .15s ease;
        }

        #tablaVentas tbody tr:hover {
            background-color: var(--bs-tertiary-bg);
        }

        #tablaVentas tbody td {
            border-color: var(--surface-border);
            vertical-align: middle;
        }

        /* Fila de totales — adaptativa */
        #tablaVentas tbody tr.table-light {
            --bs-table-bg: var(--bs-tertiary-bg);
            --bs-table-color: var(--bs-body-color);
            --bs-table-border-color: var(--surface-border);
        }

        .card-title-text {
            color: var(--bs-emphasis-color);
            letter-spacing: -.01em;
        }

        /* ============================================================
       FILTROS
       ============================================================ */
        .filter-card {
            background: var(--bs-body-bg);
            border: 1px solid var(--surface-border);
            border-radius: var(--surface-radius);
            box-shadow: var(--shadow-soft);
        }

        .filter-card .form-control,
        .filter-card .form-select,
        .filter-card .input-group-text {
            background-color: var(--bs-body-bg);
            border-color: var(--surface-border);
            color: var(--bs-body-color);
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .filter-card .form-control:focus,
        .filter-card .form-select:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 .15rem rgba(var(--bs-primary-rgb), .15);
        }

        /* ============================================================
       BOTONES
       ============================================================ */
        .btn-action {
            background-color: var(--bs-secondary-bg);
            color: var(--bs-body-color);
            border: 1px solid var(--surface-border);
        }

        .btn-action:hover {
            background-color: var(--bs-tertiary-bg);
            color: var(--bs-emphasis-color);
        }

        /* Botón animado — degradado sobrio, adaptado a dark mode */
        .btn-animado-entrega {
            position: relative;
            overflow: hidden;
            color: #fff;
            font-weight: 600;
            letter-spacing: .3px;
            transition: transform .25s ease, box-shadow .25s ease;
            background: linear-gradient(135deg, #4f46e5, #7c3aed, #db2777);
            background-size: 200% 200%;
            box-shadow: 0 4px 14px rgba(79, 70, 229, .28);
        }

        .btn-animado-entrega:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(79, 70, 229, .4);
            color: #fff;
        }

        .btn-animado-entrega::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .28), transparent);
            animation: brillo 3.5s linear infinite;
        }

        @keyframes brillo {
            0% {
                left: -120%;
            }

            100% {
                left: 140%;
            }
        }

        /* ============================================================
       PAGE LOADER
       ============================================================ */
        #pageLoader {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(245, 245, 247, .85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: opacity .35s ease, visibility .35s ease;
        }

        [data-bs-theme="dark"] #pageLoader {
            background: rgba(28, 28, 30, .85);
        }

        #pageLoader.oculto {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .page-loader-logo {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #376bd8, #2855b8);
            color: #fff;
            font-size: 1.8rem;
            box-shadow: 0 12px 30px rgba(55, 107, 216, .35);
            animation: pulseLogo 1.6s ease-in-out infinite;
        }

        .page-loader-spinner {
            margin-top: 22px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 3px solid rgba(55, 107, 216, .15);
            border-top-color: #376bd8;
            animation: girar .85s linear infinite;
        }

        .page-loader-text {
            margin-top: 16px;
            font-weight: 600;
            font-size: .9rem;
            color: var(--bs-body-color);
        }

        @keyframes girar {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulseLogo {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.06);
            }
        }

        /* ============================================================
       MODALES Y OTROS
       ============================================================ */
        .modal-header {
            background-color: var(--bs-emphasis-color);
            color: var(--bs-body-bg);
            border: none;
        }

        .input-entrega {
            border: 2px solid var(--bs-success) !important;
            max-width: 90px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php if (function_exists('renderizarLayout')) {
        renderizarLayout($paginaActual);
    } ?>
    <div id="pageLoader">
        <div class="page-loader-logo">
            <i class="bi bi-bag-check-fill"></i>
        </div>
        <div class="page-loader-spinner"></div>
        <div class="page-loader-text">Cargando historial de ventas…</div>
    </div>
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold card-title-text m-0">Historial de entregas</h3>
                <div id="loader" class="spinner-border spinner-border-sm text-secondary d-none"></div>
            </div>

            <div class="card filter-card mb-4">
                <div class="card-body p-4">

                    <!-- Header del card -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary"
                                style="width: 38px; height: 38px;">
                                <i class="bi bi-funnel-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Filtros de búsqueda</h6>
                                <small class="text-body-secondary">Refina los resultados de ventas</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                            onclick="limpiarFiltros()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar
                        </button>
                    </div>

                    <!-- Filtros -->
                    <div class="row g-2 align-items-end">

                        <!-- Buscador -->
                        <div class="col-xxl-2 col-xl-2 col-lg-3 col-md-4 col-sm-6" style="min-width: 150px;">
                            <label class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                style="font-size: 0.7rem;">Buscador</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-body-tertiary border-end-0 rounded-start-3 px-2">
                                    <i class="bi bi-search text-body-secondary" style="font-size: 0.75rem;"></i>
                                </span>
                                <input type="text" id="f_search" class="form-control border-start-0 rounded-end-3"
                                    placeholder="Folio..." oninput="filtrarConDebounce()">
                            </div>
                        </div>



                        <div class="col-xxl col-xl col-lg col-md-3 col-sm-6" style="min-width: 130px;">
                            <label for="select-encargado"
                                class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                style="font-size: 0.7rem;">Vendedor</label>
                            <select class="form-select form-select-sm rounded-3" id="select-encargado" name="usuario_id"
                                onchange="getDespachos()">
                                <option value="">Todos...</option>
                            </select>
                        </div>



                        <div class="col-xxl col-xl col-lg col-md-3 col-sm-6" style="min-width: 120px;">
                            <label class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                style="font-size: 0.7rem;">Periodo</label>
                            <select id="f_rango" class="form-select form-select-sm rounded-3" onchange="togglePerso()">
                                <option value="hoy">Hoy</option>
                                <option value="ayer">Ayer</option>
                                <option value="semana" selected>Semana</option>
                                <option value="mes">Mes</option>
                                <option value="todos">Historial</option>
                                <option value="personalizado">Rango...</option>
                            </select>
                        </div>

                        <div class="col-xxl-3 col-xl-4 col-lg-5 col-md-6 col-sm-12 d-none" id="div_p">
                            <label class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                style="font-size: 0.7rem;">Rango de Fechas</label>
                            <div class="input-group input-group-sm">
                                <input type="date" id="f_ini" class="form-control rounded-start-3"
                                    value="<?= date('Y-m-d') ?>" onchange="getDespachos()">
                                <span class="input-group-text bg-body-tertiary border-start-0 border-end-0 px-2">
                                    <i class="bi bi-arrow-right text-body-secondary"></i>
                                </span>
                                <input type="date" id="f_fin" class="form-control rounded-end-3"
                                    value="<?= date('Y-m-d') ?>" onchange="getDespachos()">
                            </div>
                        </div>

                        <div class="col-xxl col-xl col-lg col-md-3 col-sm-6" style="min-width: 120px;">
                            <label class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                style="font-size: 0.7rem;">Ubicación</label>
                            <select id="f_almacen" class="form-select form-select-sm rounded-3"
                                onchange="getDespachos()">
                                <?php if ($esadmin): ?>
                                    <option value="0">Todos</option>
                                <?php endif; ?>
                                <?php foreach ($almacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= ($a['id'] == $_SESSION['almacen_id']) ? 'selected' : '' ?>>
                                        <?= $a['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                    </div>
                </div>
            </div>

            <div class="scroll-table shadow-sm">
                <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0" id="tablaVentas">
                        <thead class="sticky-top" style="top: 0; z-index: 10;">
                            <tr>
                                <th class="ps-3">Fecha</th>
                                <th>venta</th>
                                <th>Reparto</th>
                                <th>Cliente</th>
                                <th>Almacén</th>
                                <th>Encargado</th>
                                <th>Vehículo</th>
                                <th>Venta material</th>
                                <th>Costo</th>
                                <th>Ganancia</th>
                                <th class="text-end pe-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Filas generadas por getDespachos() -->
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php require_once __DIR__ . '/ventasHistorialModales/imprimirDetalleVenta.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/registarAbono.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/evidenciasEntregaModel.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/editarVentaModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/facturaModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/verDetalleModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalGananciaVenta.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalImprimirReporteGanancia.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalSolicitudCancelacion.php'; ?>
    <?php require_once __DIR__ . '/entregasComponets/modalEntregaVentas.php'; ?>

    <script>
        let timerDebounce = null;
        let modalCancelarVenta = null;
        const modalObj = new bootstrap.Modal('#modalDetalle');
        let ventaActual = null;
        const URL_CONTROLLER = '/cfsistem/app/controllers/despachosHistorialController.php';

        function filtrarConDebounce() {
            clearTimeout(timerDebounce);
            timerDebounce = setTimeout(() => {
                getDespachos();
            }, 400);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const elCancelar = document.getElementById('modalCancelarVenta');
            if (elCancelar) {
                modalCancelarVenta = new bootstrap.Modal(elCancelar);
            }
        });

        cargarUsuariosSelect();

        async function cargarUsuariosSelect() {
            const select = document.getElementById('select-encargado');
            if (!select) return;

            try {
                const url = `/cfsistem/app/controllers/entregasController.php?ajax=get_recursos_sucursal&almacen_id=0`;
                const respuesta = await fetch(url);
                const resultado = await respuesta.json();

                if (!resultado.success) throw new Error(resultado.message || 'Error del servidor');

                // ⬇️ quitar .data
                const choferes = Array.isArray(resultado.choferes) ? resultado.choferes : [];
                console.lo

                // limpiar opciones previas (excepto el placeholder)
                select.querySelectorAll('option:not([value=""])').forEach(o => o.remove());

                if (!choferes.length) {
                    select.innerHTML = '<option value="">Sin choferes disponibles</option>';
                    return;
                }

                choferes.forEach(usuario => {
                    const opcion = document.createElement('option');
                    opcion.value = usuario.id;
                    opcion.textContent = usuario.nombre;
                    select.appendChild(opcion);
                });

            } catch (error) {
                select.innerHTML = '<option value="">Error al cargar la lista</option>';
                console.error('Error al ejecutar cargarUsuariosSelect:', error);
            }
        }
        async function getDespachos() {
            $('#pageLoader').removeClass('oculto');
            $('#loader').removeClass('d-none');

            const params = new URLSearchParams({
                action: 'listarGananciaDespacho',
                f_search: $('#f_search').val(),
                f_rango: $('#f_rango').val(),
                f_inicio: $('#f_ini').val(),
                f_fin: $('#f_fin').val(),
                f_almacen: $('#f_almacen').val(),


                f_encargado: $('#select-encargado').val() ?? '',

            });
            console.log('🎯 f_encargado =', JSON.stringify($('#select-encargado').val()),
                '| #opciones =', $('#select-encargado option').length,
                '| URL =', URL_CONTROLLER + '?' + params.toString());
            // Helper: botón-icono compacto, consistente y accesible
            const iconBtn = (icon, variant, onclick, title) =>
                `<button type="button"
                 class="btn btn-sm btn-${variant} border-0 rounded-2 p-1 d-inline-flex align-items-center justify-content-center"
                 style="width:28px;height:28px"
                 onclick="${onclick}"
                 title="${title}"
                 aria-label="${title}">
             <i class="bi ${icon}" style="font-size:.85rem"></i>
         </button>`;

            try {
                const res = await fetch(`${URL_CONTROLLER}?${params.toString()}`);
                const rawData = await res.json();

                if (rawData && rawData.error) {
                    throw new Error(rawData.message || 'Error en el servidor');
                }

                const data = Array.isArray(rawData)
                    ? rawData
                    : (Array.isArray(rawData?.data) ? rawData.data : []);

                let totalVendido = 0;
                let totalGanancia = 0;
                let deuda = 0;
                const rolAct = <?= intval($rol ?? 2) ?>;

                const filasHTML = data.map(v => {
                    const entregaId = v.entrega_id ?? v.id;
                    const ventaId = v.venta_id ?? v.id;
                    const costo = parseFloat(v.costo_mercancia_vendida) || 0;
                    const ventaPactada = parseFloat(v.venta_pactada_total ?? v.total) || 0;
                    const ganancia = (v.ganancia_entrega !== undefined && v.ganancia_entrega !== null)
                        ? (parseFloat(v.ganancia_entrega) || 0)
                        : (ventaPactada - costo);

                    let total = 0;
                    let pagado = 0;
                    if (v.estado_general !== 'cancelada') {
                        total = ventaPactada;
                        pagado = parseFloat(v.pagado) || 0;
                    }
                    const saldo = costo;

                    if (!v.estado_general || v.estado_general === 'activa') {
                        totalVendido += total;
                        totalGanancia += ganancia;
                        deuda += saldo;
                    }

                    // Fecha formateada
                    let fechaFormateada = '-';
                    if (v.fecha) {
                        const f = new Date(String(v.fecha).replace(/\s/, 'T'));
                        if (!isNaN(f.getTime())) {
                            const dd = String(f.getDate()).padStart(2, '0');
                            const mm = String(f.getMonth() + 1).padStart(2, '0');
                            const yy = f.getFullYear();
                            const hh = String(f.getHours()).padStart(2, '0');
                            const mi = String(f.getMinutes()).padStart(2, '0');
                            fechaFormateada = `${dd}/${mm}/${yy} ${hh}:${mi}`;
                        }
                    }

                    // Bloque de acciones (solo si la venta está activa)


                    const cancelada = (!v.estado_general || v.estado_general === 'activa') ? `
    ${iconBtn('bi-truck', 'outline-primary', `inprimirGananciaDespacho('${v.entrega_id}','${v.folio ?? ''}')`, 'Ver Despacho')}
    ${iconBtn('bi-graph-up-arrow', 'outline-success', `imprimirVenta('${v.venta_id_id}','${v.folio ?? ''}')`, `Ver Ganancia Venta #${ventaId}`)}
    ${iconBtn('bi-images', 'outline-info', `abrirModalEvidencias(${v.entrega_id})`, 'Evidencias')}
    ${iconBtn('bi-x-circle', 'outline-danger', `cancelarEntrega('${v.entrega_id}')`, 'Cancelar Entrega')}
` : '';

                    return `<tr>
                <td class="ps-3 small">${fechaFormateada}</td>
                <td class="fw-bold">${v.venta_id ?? ('#' + String(entregaId).padStart(5, '0'))}</td>
                <td class="fw-bold">${v.entrega_id ?? ('#' + String(entregaId).padStart(5, '0'))}</td>
                <td><div class="small fw-bold">${v.cliente ?? ''}</div></td>
                <td><span class="badge bg-light text-dark border fw-normal">${v.almacen_origen ?? ''}</span></td>
                <td><div class="small fw-bold">${v.encargado ?? ''}</div></td>
                <td><div class="small fw-bold">${v.vehiculo_nombre ?? ''} [${v.placas ?? ''}]</div></td>
                <td class="fw-bold card-title-text">$${total.toFixed(2)}</td>
                <td class="fw-bold card-title-text">$${costo.toFixed(2)}</td>
                <td class="fw-bold ${ganancia >= 0 ? 'text-success' : 'text-danger'}">$${ganancia.toFixed(2)}</td>
                <td class="text-end pe-3">
                    <div class="d-inline-flex align-items-center gap-1 bg-white rounded-3 shadow-sm border p-1"
                         role="group" aria-label="Acciones de venta">
                        
                        ${cancelada}
                    </div>
                </td>
            </tr>`;
                }).join('');

                const totalesFila = `<tr class="table-light fw-bold border-top border-dark">
            <td class="ps-3 small"></td>
            <td class="fw-bold">TOTALES</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="card-title-text">Total: $${totalVendido.toFixed(2)}</td>
            <td class="text-warning">Costo: $${deuda.toFixed(2)}</td>
            <td class="text-success">Ganancia: $${totalGanancia.toFixed(2)}</td>
            <td></td>
        </tr>`;

                $('#tablaVentas tbody').html(filasHTML + totalesFila);
            } catch (e) {
                console.error("Error al cargar despachos/ventas:", e);
            } finally {
                $('#loader').addClass('d-none');
                setTimeout(() => {
                    $('#pageLoader').addClass('oculto');
                }, 300);
            }
        } document.addEventListener('input', e => {
            if (e.target.classList.contains('input-entrega1')) {
                const max = parseFloat(e.target.max) || 0;
                const min = parseFloat(e.target.min) || 0;
                const factor = parseFloat(e.target.dataset.factor) || 1;

                let value = e.target.value;

                if (value === "") {
                    const contenedor = e.target.parentElement;
                    const inputEntrega = contenedor.querySelector('.input-entrega');
                    if (inputEntrega) {
                        inputEntrega.value = "";
                    }
                    return;
                }

                value = parseFloat(value);
                if (isNaN(value)) return;

                if (value > max) value = max;
                if (value < min) value = min;

                e.target.value = value;

                const contenedor = e.target.parentElement;
                const inputEntrega = contenedor.querySelector('.input-entrega');
                if (inputEntrega) {
                    inputEntrega.value = (value * factor).toFixed(2);
                }
            }
        });

        function togglePerso() {
            $('#div_p').toggleClass('d-none', $('#f_rango').val() !== 'personalizado');
            getDespachos();
        }

        function alternarModo(e) {
            $('.col-input').toggleClass('d-none', !e);
            $('#btnHabilitar').toggle(!e && ventaActual.info.estado_entrega !== 'entregado');
            $('#controlesGuardar').toggleClass('d-none', !e);
        }

        $(document).ready(function () {
            getDespachos();
            $('#f_rango').on('change', togglePerso);
            console.log("Sistema de historial listo.");
        });

        document.querySelectorAll('input[type="text"], textarea').forEach(elemento => {
            elemento.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });
    </script>
</body>

</html>
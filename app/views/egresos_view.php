<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Egresos | Sistema Almacén</title>
    <link rel="icon" type="image/png" href="/cfsistem/public/assets/logo.png">
    <link rel="shortcut icon" href="/cfsistem/public/assets/logo.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>

    <style>
        :root {
            --nav-height: 65px;
            --sidebar-width: 260px;
            --primary-radius: 12px;
        }

        /* --- ESTRUCTURA BASE --- */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: 65px;
            padding: 1.5rem;
            min-height: calc(100vh - var(--nav-height));
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
        }

        /* --- COMPONENTES --- */
        .card-kpi {
            border: none;
            border-radius: var(--primary-radius);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1rem;
        }

        .table-responsive {
            width: 100%;
            max-width: 100%;
            border-radius: var(--primary-radius);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* --- TABLA PRINCIPAL --- */
        #egresosTabla {
            min-width: 900px;
            width: 100% !important;
        }

        #egresosTabla th,
        #egresosTabla td,
        .dataTables_scrollHeadInner th,
        .dataTables_scrollHeadInner td,
        .dataTables_scrollBody th,
        .dataTables_scrollBody td {
            white-space: nowrap;
        }

        #egresosTabla td:nth-child(6),
        .dataTables_scrollBody td:nth-child(6) {
            white-space: normal;
            max-width: 150px;
        }

        .card-kpi h3 {
            font-size: 1.25rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* --- BARRA DE ACCIONES --- */
        .action-bar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .btn-action-slate {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-action-slate:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .btn-action-warning {
            background: #fffbebf5;
            border: 1px solid #fde68a;
            color: #b45309;
            font-weight: 600;
        }

        .btn-action-warning:hover {
            background: #fef3c7;
            border-color: #fcd34d;
            color: #92400e;
        }

        .btn-action-primary {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-weight: 600;
        }

        .btn-action-primary:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            color: #1e40af;
        }

        /* --- DARK MODE --- */
        [data-bs-theme="dark"] .action-bar,
        .dark .action-bar {
            background: #0f172a;
            border-color: #1e293b;
            box-shadow: none;
        }

        [data-bs-theme="dark"] .btn-action-slate,
        .dark .btn-action-slate {
            background: #1e293b;
            border-color: #334155;
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .btn-action-slate:hover,
        .dark .btn-action-slate:hover {
            background: #334155;
            color: #f8fafc;
            border-color: #475569;
        }

        [data-bs-theme="dark"] .btn-action-warning,
        .dark .btn-action-warning {
            background: rgba(245, 158, 11, 0.1);
            border-color: rgba(245, 158, 11, 0.3);
            color: #fbbf24;
        }

        [data-bs-theme="dark"] .btn-action-primary,
        .dark .btn-action-primary {
            background: rgba(59, 130, 246, 0.1);
            border-color: rgba(59, 130, 246, 0.3);
            color: #60a5fa;
        }

        /* --- RESPONSIVE (MÓVIL Y TABLET) --- */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem 0.5rem;
            }

            h2 {
                font-size: 1.35rem;
            }

            .action-bar {
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.5rem !important;
            }

            .action-bar>div {
                width: 100%;
                justify-content: stretch !important;
            }

            .action-bar .btn {
                flex: 1 1 auto;
                font-size: 0.8rem;
                padding: 0.45rem 0.6rem;
            }

            .form-control,
            .form-select,
            .btn {
                min-height: 44px;
            }

            .card-kpi h3 {
                font-size: 1rem;
            }
        }

        /* --- GESTIÓN DE MODALES (Z-INDEX) --- */
        #modalGasto,
        #modalNuevaCompra,
        #compraDetalle_seccionImpresion,
        #compraDetalle_modalPrincipal,
        #gastoDetalle_seccionImpresion,
        #gastoDetalle_modalPrincipal,
        #modalAjusteFaltante {
            z-index: 1060 !important;
        }

        #modalAgregarProducto,
        #modalNuevoProveedorRapido,
        #modalConfirmarExcedente {
            z-index: 1110 !important;
        }

        #modalAgregarCategoria,
        #modalNuevaCategoriaGasto {
            z-index: 1160 !important;
        }

        .modal-backdrop:nth-of-type(1) {
            z-index: 1055 !important;
        }

        .modal-backdrop:nth-of-type(2) {
            z-index: 1105 !important;
        }

        .modal-backdrop:nth-of-type(3) {
            z-index: 1155 !important;
        }

        .select2-container--open {
            z-index: 9999 !important;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            display: flex;
            align-items: center;
        }

        /* ============================================
        WRAPPER + SCROLL DEL DATATABLE
        ============================================ */
        .tabla-wrapper {
            border-radius: 0.5rem;
        }

        .dataTables_scroll {
            border: none !important;
        }

        .dataTables_scrollHeadInner,
        .dataTables_scrollHeadInner table,
        .dataTables_scrollBody table {
            margin-bottom: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        .dataTables_scrollHeadInner {
            padding: 0 !important;
            width: 100% !important;
        }

        .dataTables_scrollHead {
            overflow: hidden !important;
            border-bottom: 2px solid #dee2e6 !important;
        }

        .dataTables_scrollHeadInner table thead th {
            border-bottom: none !important;
            vertical-align: middle !important;
            line-height: 1.25 !important;
            padding-top: 0.85rem !important;
            padding-bottom: 0.85rem !important;
        }

        .dataTables_scrollBody {
            border-top: none !important;
            overflow-y: auto !important;
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 #f1f5f9;
        }

        /* ❌ ELIMINADO display: none para evitar desfases del header al usar scrollX de DataTables */

        .dataTables_scrollHeadInner table,
        .dataTables_scrollBody table {
            width: 100% !important;
            min-width: 900px !important;
        }

        .dataTables_scrollBody::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .dataTables_scrollBody::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }

        .dataTables_scrollBody::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        /* --- MENÚ DESPLEGABLE DE COLUMNAS --- */
        div.dt-button-collection {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
            padding: 10px !important;
            max-width: none !important;
            width: auto !important;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            border-radius: 8px !important;
            border: 1px solid #dee2e6 !important;
            background-color: #fff !important;
        }

        div.dt-button-collection .dt-button {
            float: none !important;
            margin: 0 !important;
            border-radius: 6px !important;
            font-size: 0.85rem !important;
        }

        div.dt-button-collection .dt-button.active {
            background-color: #198754 !important;
            color: #fff !important;
            border-color: #198754 !important;
        }

        .dt-buttons-source {
            display: none;
        }

        .dataTables_scrollBody thead {
            visibility: collapse !important;
        }

        /* iOS Safari: modal scrollable + viewport dinámico */
        @supports (-webkit-touch-callout: none) {
            .modal-dialog {
                /* iOS necesita margen para que el modal no toque el notch ni el home indicator */
                margin: max(0.5rem, env(safe-area-inset-top)) auto max(0.5rem, env(safe-area-inset-bottom)) auto;
            }

            .modal-content {
                /* La clave: altura dinámica del viewport, no 100vh */
                max-height: calc(100dvh - 1rem);
            }

            .modal-body {
                overflow-y: auto !important;
                -webkit-overflow-scrolling: touch;
                overscroll-behavior: contain;
            }
        }

        /* Fallback para navegadores sin dvh */
        .modal-dialog.modal-dialog-scrollable .modal-content {
            max-height: calc(100vh - 1rem);
        }

        @supports (height: 100dvh) {
            .modal-dialog.modal-dialog-scrollable .modal-content {
                max-height: calc(100dvh - 1rem);
            }
        }
    </style>
</head>

<body class="">

    <?php renderizarLayout($tituloPagina); ?>

    <main class="main-content">
        <div class="container-fluid">

            <div class="row align-items-center mb-4 g-3">
                <div class="col-12 col-lg-7">
                    <h2 class="fw-bold card-title-text mb-1" style="letter-spacing: -0.5px;">Compras y Gastos</h2>
                    <p class="text-body-secondary mb-0 small text-uppercase fw-semibold" style="letter-spacing: 0.5px;">
                        <i class="bi bi-layers-half"></i> Gestión de flujo de caja e inventario

                    </p>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end justify-content-start">

                        <div class="dropdown">
                            <button class="btn btn-add dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false" style="border-radius: 10px; background: #127717; color: #ffffff;">
                                <i class="bi bi-gear me-2"></i> Solicitudes de compra
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="#"
                                        onclick="nuevaSolicitud()">
                                        <i class="bi bi-plus-lg text-success"></i> Crear Solicitud
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2"
                                        href="/cfsistem/app/controllers/solicitudesCompraController.php">
                                        <i class="bi bi-list-ul text-primary"></i> Gestionar Solicitudes
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-3 p-2 action-bar">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                    class="btn btn-sm btn-action-slate px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="generarExcelGastos()">
                                    <i class="bi bi-cash-stack text-danger fs-6"></i>
                                    <span>Exportar Gastos</span></button>
                                <button type="button"
                                    class="btn btn-sm btn-action-slate px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="imprimirTablaPDF('egresosTabla')">
                                    <i class="bi bi-printer-fill text-primary fs-6"></i>
                                    <span>PDF</span>
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-action-slate px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="exportarTablaCSV('egresosTabla','')">
                                    <i class="bi bi-filetype-csv text-success fs-6"></i>
                                    <span>CSV</span>
                                </button>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <button type="button"
                                    class="btn btn-sm btn-action-warning px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="abrirModalGasto()">
                                    <i class="bi bi-cash-stack fs-6"></i>
                                    <span>Nuevo Gasto</span>
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-action-primary px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="abrirModalCompra()">
                                    <i class="bi bi-cart-plus-fill fs-6"></i>
                                    <span>Nueva Compra</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-3">
                    <?php
                    $periodo_sel = $_GET['periodo_filtro'] ?? 'hoy';
                    $tipo_sel = $_GET['tipo_filtro'] ?? 'todos';
                    $categoria_gasto_id = $_GET['categoria_gasto_filtro'] ?? 0;
                    ?>
                    <form id="formFiltros" method="GET" action="">
                        <div class="row g-2 align-items-end flex-xl-nowrap">
                            <div class="col-6 col-xl">
                                <!-- Buscador global en tiempo real -->

                                <label class="form-label fw-bold small text-uppercase text-primary mb-1">
                                    <i class="bi bi-search me-1"></i> Buscar
                                </label>
                                <input type="text" id="buscadorGlobal"
                                    class="form-control form-control-sm border border-subtle"
                                    style="border-radius: 10px;" placeholder="Escribe para buscar...">

                            </div>

                            <div class="col-6 col-xl">
                                <label class="form-label fw-bold small text-uppercase text-primary mb-1">
                                    <i class="bi bi-calendar3 me-1"></i> Periodo
                                </label>
                                <select id="filtro_rapido" name="periodo_filtro"
                                    class="form-select form-select-sm border border-subtle fw-bold"
                                    style="border-radius: 10px;">
                                    <option value="hoy" <?= ($periodo_sel == 'hoy') ? 'selected' : '' ?>>Hoy</option>
                                    <option value="ayer" <?= ($periodo_sel == 'ayer') ? 'selected' : '' ?>>Ayer</option>
                                    <option value="semana" <?= ($periodo_sel == 'semana') ? 'selected' : '' ?>>Esta Semana
                                    </option>
                                    <option value="mes" <?= ($periodo_sel == 'mes') ? 'selected' : '' ?>>Este Mes</option>
                                    <option value="personalizado" <?= ($periodo_sel == 'personalizado') ? 'selected' : '' ?>>📅 Personalizado</option>
                                </select>
                            </div>

                            <div
                                class="col-6 col-xl div-fechas <?= ($periodo_sel !== 'personalizado') ? 'd-none' : '' ?>">
                                <label
                                    class="form-label fw-bold small text-uppercase text-body-secondary mb-1">Desde</label>
                                <input type="date" name="desde" id="fecha_desde"
                                    class="form-control form-control-sm border border-subtle"
                                    style="border-radius: 10px;" value="<?= $fecha_desde ?>" <?= ($periodo_sel !== 'personalizado') ? 'disabled' : '' ?>>
                            </div>

                            <div
                                class="col-6 col-xl div-fechas <?= ($periodo_sel !== 'personalizado') ? 'd-none' : '' ?>">
                                <label
                                    class="form-label fw-bold small text-uppercase text-body-secondary mb-1">Hasta</label>
                                <input type="date" name="hasta" id="fecha_hasta"
                                    class="form-control form-control-sm border border-subtle"
                                    style="border-radius: 10px;" value="<?= $fecha_hasta ?>" <?= ($periodo_sel !== 'personalizado') ? 'disabled' : '' ?>>
                            </div>

                            <div class="col-6 col-xl">
                                <label class="form-label fw-bold small text-uppercase text-primary mb-1">Mostrar</label>
                                <select name="tipo_filtro" id="tipo_filtro"
                                    class="form-select form-select-sm fw-bold border border-subtle"
                                    style="border-radius: 10px;">
                                    <option value="todos" <?= ($tipo_sel == 'todos') ? 'selected' : '' ?>>Compras y Gastos
                                    </option>
                                    <option value="compra" <?= ($tipo_sel == 'compra') ? 'selected' : '' ?>>🛒 Compras
                                    </option>
                                    <option value="gasto" <?= ($tipo_sel == 'gasto') ? 'selected' : '' ?>>💸 Gastos
                                    </option>
                                </select>
                            </div>

                            <div class="col-6 col-xl">
                                <label class="form-label fw-bold small text-uppercase text-primary mb-1">Método</label>
                                <select name="metodo_filtro" id="metodo_filtro"
                                    class="form-select form-select-sm border border-subtle"
                                    style="border-radius: 10px;">
                                    <option value="todos" <?= $metodo_filtro == 'todos' ? 'selected' : '' ?>>Todos</option>
                                    <option value="efectivo" <?= $metodo_filtro == 'efectivo' ? 'selected' : '' ?>>Efectivo
                                    </option>
                                    <option value="transferencia" <?= $metodo_filtro == 'transferencia' ? 'selected' : '' ?>>Transferencia</option>
                                    <option value="tarjeta" <?= $metodo_filtro == 'tarjeta' ? 'selected' : '' ?>>Tarjeta
                                    </option>
                                </select>
                            </div>

                            <div class="col-6 col-xl">
                                <label class="form-label fw-bold small text-uppercase text-primary mb-1">Exceso</label>
                                <select name="deuda_filtro" id="deuda_filtro"
                                    class="form-select form-select-sm border border-subtle"
                                    style="border-radius: 10px;">
                                    <option value="todos" <?= $deuda_filtro == 'todos' ? 'selected' : '' ?>>Todos</option>
                                    <option value="1" <?= $deuda_filtro == '1' ? 'selected' : '' ?>>Con deuda</option>
                                    <option value="0" <?= $deuda_filtro == '0' ? 'selected' : '' ?>>Sin deuda</option>
                                </select>
                            </div>

                            <div class="col-6 col-xl d-none" id="contenedor_categoria">
                                <label
                                    class="form-label fw-bold small text-uppercase text-body-secondary mb-1">Categoría</label>
                                <select id="categoria_gasto_filtro" name="categoria_gasto_filtro"
                                    class="form-select form-select-sm border border-subtle"
                                    style="border-radius: 10px;">
                                    <option value="0">-- Todas --</option>
                                    <?php foreach ($listaCategoriasGastos as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= ($categoria_gasto_id == $cat['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-6 col-xl">
                                <label
                                    class="form-label fw-bold small text-uppercase text-body-secondary mb-1">Almacén</label>
                                <select id="almacen_filtro" name="almacen_filtro"
                                    class="form-select form-select-sm border border-subtle"
                                    style="border-radius: 10px;">
                                    <option value="0">🌐 Todos</option>
                                    <?php foreach ($almacenes as $alm): ?>
                                        <option value="<?= $alm['id'] ?>" <?= (isset($_GET['almacen_filtro']) && $_GET['almacen_filtro'] == $alm['id']) ? 'selected' : '' ?>>
                                            📍 <?= $alm['nombre'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-6 col-xl-auto">
                                <label
                                    class="form-label fw-bold small text-uppercase text-body-secondary mb-1 d-block">Ver
                                    Columnas</label>
                                <div id="contenedorBotonColumnas"></div>
                                <button type="button"
                                    class="btn btn-sm btn-action-slate px-3 py-2 d-inline-flex align-items-center gap-2"
                                    onclick="resetearTablaEgresos()">
                                    <i class="bi bi-arrow-clockwise text-primary fs-6"></i>
                                    <span>Restablecer</span>
                                </button>
                            </div>


                            <!-- <div class="col-6 col-xl-auto">
                                <button type="submit"
                                    class="btn btn-primary btn-sm shadow-sm d-flex align-items-center justify-content-center w-100 px-3"
                                    style="border-radius: 10px; height: 31px; transition: all 0.3s;" title="Filtrar">
                                    <i class="bi bi-funnel-fill" style="font-size: 1rem;"></i>
                                </button>
                            </div> -->

                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="card card-kpi border-start border-primary border-4 p-2">
                        <div class="card-body py-2">
                            <p class="text-body-secondary small fw-bold mb-1">TOTAL COMPRAS</p>
                            <h3 id="kpi_compras" class="fw-bold mb-0 text-primary text-truncate">
                                $ <?= number_format($totalSumCompras, 2) ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card card-kpi border-start border-warning border-4 p-2">
                        <div class="card-body py-2">
                            <p class="text-body-secondary small fw-bold mb-1">GASTOS OPERATIVOS</p>
                            <h3 id="kpi_gastos" class="fw-bold mb-0 text-warning text-truncate">
                                $ <?= number_format($totalSumGastos, 2) ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card card-kpi border-start border-danger border-4 p-2">
                        <div class="card-body py-2">
                            <p class="text-danger small fw-bold mb-1">TOTAL EGRESOS</p>
                            <h3 id="kpi_total" class="fw-bold mb-0 card-title-text text-truncate">
                                $ <?= number_format($granTotalEgresos, 2) ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="tabla-wrapper shadow-sm rounded-3 border">
                    <table class="table table-hover align-middle mb-0" id="egresosTabla">
                        <thead class="table align-middle" style="border-bottom: 2px solid #dee2e6;">
                            <tr class="text-secondary">
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">RECEPCION</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Compra</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Almacén</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Fecha</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Tipo</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Entidad</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Total</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Método</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Estado</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Doc</th>
                                <th class="py-3 fw-bold text-uppercase text-center"
                                    style="font-size: 0.75rem; letter-spacing: 0.5px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (!empty($egresos) && is_array($egresos)): ?>
                                <?php foreach ($egresos as $e): ?>
                                    <?php
                                    $id = (int) ($e['id'] ?? 0);
                                    $tipo = (string) ($e['tipo'] ?? '');
                                    $folio = (string) ($e['folio'] ?? '');
                                    $solicitudId = (int) ($e['solicitud_id'] ?? 0);
                                    $almacenNom = (string) ($e['almacen_nombre'] ?? 'N/A');
                                    $fechaRaw = $e['fecha'] ?? '';
                                    $tsFecha = (!empty($fechaRaw) && $fechaRaw !== '0000-00-00 00:00:00') ? strtotime((string) $fechaRaw) : false;
                                    $fechaFmt = $tsFecha ? date('d/m/Y H:i', $tsFecha) : '—';
                                    $entidad = (string) ($e['entidad'] ?? '—');
                                    $total = is_numeric($e['total'] ?? null) ? (float) $e['total'] : 0.0;
                                    $tieneDeuda = (int) ($e['tiene_deuda'] ?? 0);
                                    $pagadoCpp = (int) ($e['pagado_cpp'] ?? 0);
                                    $faltantes = is_numeric($e['piezas_faltantes'] ?? null) ? (float) $e['piezas_faltantes'] : 0.0;
                                    $docUrl = (string) ($e['documento_url'] ?? '');

                                    $prefijo = match ($tipo) {
                                        'compra' => 'FC-',
                                        'gasto' => 'FG-',
                                        'pago_deuda' => 'PD-',
                                        default => ''
                                    };

                                    $bg_tipo = match ($tipo) {
                                        'compra' => 'bg-success bg-opacity-10 text-success border-info-subtle',
                                        'gasto' => 'bg-dark bg-opacity-10 text-dark-emphasis border-dark-subtle',
                                        'pago_deuda' => 'bg-primary bg-opacity-10 text-primary border-primary-subtle',
                                        default => 'bg-secondary bg-opacity-10 text-secondary border-secondary-subtle'
                                    };

                                    $metodo = strtoupper(trim((string) ($e['metodo_pago'] ?? 'EFECTIVO')));
                                    if ($metodo === '') {
                                        $metodo = 'EFECTIVO';
                                    }
                                    $dot_color = 'text-secondary';
                                    if (str_contains($metodo, 'EFECT')) {
                                        $dot_color = 'text-success';
                                    } elseif (str_contains($metodo, 'TARJ')) {
                                        $dot_color = 'text-primary';
                                    } elseif (str_contains($metodo, 'TRANS')) {
                                        $dot_color = 'text-warning';
                                    }

                                    $folioEsc = htmlspecialchars($folio, ENT_QUOTES, 'UTF-8');
                                    $tipoEsc = htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8');
                                    $fnCancel = ($tipo === 'compra') ? 'confirmarCancelacionCompra' : 'confirmarCancelacionGasto';
                                    ?>
                                    <tr class="border-bottom" style="transition: background-color 0.15s ease;">
                                        <td class="text-center">
                                            <span class="fw-bold card-title-text" style="letter-spacing: -0.3px;">
                                                <?= htmlspecialchars($prefijo . $folio, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($solicitudId > 0): ?>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success-subtle py-1.5 px-2.5 fw-bold text-uppercase shadow-none"
                                                    style="font-size: 0.78rem; border-radius: 6px; letter-spacing: 0.5px;">
                                                    OC #<?= $solicitudId ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                                    style="width: 24px; height: 24px;">
                                                    <i class="bi bi-geo-alt text-danger" style="font-size: 0.75rem;"></i>
                                                </div>
                                                <span class="fw-medium card-title-text small text-truncate"
                                                    style="max-width: 130px;"
                                                    title="<?= htmlspecialchars($almacenNom, ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($almacenNom, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-center text-secondary small"
                                            data-order="<?= htmlspecialchars((string) $fechaRaw, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= $fechaFmt ?>
                                        </td>

                                        <td class="text-center">
                                            <span class="badge border py-1 px-2 fw-semibold text-uppercase <?= $bg_tipo ?>"
                                                style="font-size: 0.65rem; border-radius: 6px;">
                                                <?= htmlspecialchars(str_replace('_', ' ', $tipo !== '' ? $tipo : 'N/A'), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="card-title-text fw-medium small text-truncate mx-auto text-center"
                                                style="max-width: 150px;"
                                                title="<?= htmlspecialchars($entidad, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($entidad, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>

                                        <td class="fw-bold text-center card-title-text text-nowrap">
                                            <?php if ($tieneDeuda === 1): ?>
                                                <span class="text-danger me-1" title="Pendiente de pago">
                                                    <i class="bi bi-clock-history"></i>
                                                </span>
                                            <?php endif; ?>
                                            $<?= number_format($total, 2) ?>
                                        </td>

                                        <td class="text-center">
                                            <span class="small fw-semibold text-secondary text-nowrap">
                                                <i class="bi bi-circle-fill me-1 <?= $dot_color ?>"
                                                    style="font-size: 0.45rem;"></i>
                                                <?= htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($tipo === 'compra'): ?>
                                                <?php if ($faltantes > 0): ?>
                                                    <span
                                                        class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle fw-semibold px-2 py-1 d-inline-flex align-items-center gap-1 shadow-none"
                                                        style="font-size: 0.7rem;" title="Ingreso parcial / Faltantes pendientes">
                                                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 0.75rem;"></i>
                                                        Parcial
                                                    </span>
                                                <?php else: ?>
                                                    <span
                                                        class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-circle p-1 d-inline-flex align-items-center justify-content-center"
                                                        style="width: 20px; height: 20px;" title="Completo">
                                                        <i class="bi bi-check" style="font-size: 0.8rem;"></i>
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-body-secondary opacity-50 small">N/A</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-1">
                                                <?php if ($docUrl !== ''): ?>
                                                    <?php
                                                    $documentos = array_values(array_filter(
                                                        explode(';;;', $docUrl),
                                                        fn($item) => trim($item) !== ''
                                                    ));
                                                    ?>
                                                    <?php if (!empty($documentos)): ?>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light border position-relative px-2 py-1"
                                                                type="button" data-bs-toggle="dropdown" title="Ver documentos">
                                                                <i class="bi bi-folder2-open text-success"></i>
                                                                <span
                                                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"
                                                                    style="font-size: 0.55rem;">
                                                                    <?= count($documentos) ?>
                                                                </span>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2"
                                                                style="min-width:280px;">
                                                                <li>
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-center px-3 py-2">
                                                                        <span class="fw-bold text-dark small">
                                                                            <i class="bi bi-files me-1 text-primary"></i> Adjuntos
                                                                        </span>
                                                                        <button
                                                                            class="btn btn-sm btn-outline-primary py-0 px-2 text-nowrap"
                                                                            style="font-size: 0.75rem;"
                                                                            onclick="subirDocumentoCompra(<?= $id ?>, '<?= $folioEsc ?>', '<?= htmlspecialchars($docUrl, ENT_QUOTES, 'UTF-8') ?>', '<?= $tipoEsc ?>')">
                                                                            Agregar <i class="bi bi-upload"></i>
                                                                        </button>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <hr class="dropdown-divider my-1">
                                                                </li>
                                                                <?php foreach ($documentos as $doc): ?>
                                                                    <?php
                                                                    $partes = explode('|||', $doc);
                                                                    $nombre = (string) ($partes[0] ?? 'Documento');
                                                                    $direccion = trim((string) ($partes[1] ?? ''));
                                                                    $idDoc = (int) ($partes[2] ?? 0);
                                                                    if ($direccion === '') {
                                                                        continue;
                                                                    }
                                                                    ?>
                                                                    <li>
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center px-2 py-1 rounded hover-bg-light">
                                                                            <a href="../../<?= htmlspecialchars(ltrim($direccion, '/'), ENT_QUOTES, 'UTF-8') ?>"
                                                                                target="_blank"
                                                                                class="text-decoration-none text-dark text-truncate flex-grow-1 me-2 small">
                                                                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                                                                <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                                                                            </a>
                                                                            <button class="btn btn-sm text-danger p-0 border-0"
                                                                                title="Eliminar" onclick="eliminarDocumento(<?= $idDoc ?>)">
                                                                                <i class="bi bi-trash" style="font-size: 0.85rem;"></i>
                                                                            </button>
                                                                        </div>
                                                                    </li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if (($tipo === 'compra' || $tipo === 'gasto') && $docUrl === ''): ?>
                                                    <button class="btn btn-sm btn-outline-primary py-0 px-2"
                                                        style="font-size: 0.75rem;"
                                                        onclick="subirDocumentoCompra(<?= $id ?>, '<?= $folioEsc ?>', '', '<?= $tipoEsc ?>')">
                                                        <i class="bi bi-upload"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td class="text-center pe-3">
                                            <div class="d-flex justify-content-center align-items-center gap-1">
                                                <?php if ($tipo === 'compra' && $faltantes > 0): ?>
                                                    <button class="btn btn-sm btn-outline-danger py-1 px-2" title="Ajustar piezas"
                                                        onclick="abrirModalAjuste(<?= $id ?>, '<?= $folioEsc ?>')">
                                                        <i class="bi bi-wrench-adjustable" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($tipo === 'pago_deuda'): ?>
                                                    <button class="btn btn-sm btn-dark py-1 px-2" title="Ver detalle de pago"
                                                        onclick="abrirDetallePago(<?= $id ?>)">
                                                        <i class="bi bi-eye" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($tieneDeuda === 1): ?>
                                                    <button class="btn btn-sm btn-danger py-1 px-2" title="Pagar Deuda"
                                                        onclick="abrirDeudaCompra(<?= $id ?>)">
                                                        <i class="bi bi-wallet2" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($pagadoCpp === 1): ?>
                                                    <button class="btn btn-sm btn-success py-1 px-2" disabled title="Pagado">
                                                        <i class="bi bi-patch-check-fill" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($tipo !== 'pago_deuda'): ?>
                                                    <?php if ($tipo !== 'gasto'): ?>
                                                        <button class="btn btn-sm btn-light border py-1 px-2 text-primary"
                                                            title="Ver detalle" onclick="verDetalle('<?= $tipoEsc ?>', <?= $id ?>)">
                                                            <i class="bi bi-eye-fill" style="font-size: 0.8rem;"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-light border py-1 px-2 text-primary"
                                                            title="Ver detalle de gasto"
                                                            onclick="gastoDetalle_cargarVista('gasto', <?= $id ?>)">
                                                            <i class="bi bi-eye-fill" style="font-size: 0.8rem;"></i>
                                                        </button>
                                                    <?php endif; ?>

                                                    <button class="btn btn-sm btn-light border py-1 px-2 text-danger"
                                                        title="Cancelar" onclick="<?= $fnCancel ?>(<?= $id ?>, '<?= $folioEsc ?>')">
                                                        <i class="bi bi-trash3" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/egresosComponets/modalCompra.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/modalAjuste.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/modalDetalles.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/modalDetalleGasto.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/modalGasto.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/cuentasPendientes.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/historialCuentasPorPagar.php'; ?>
    <?php require_once __DIR__ . '/egresosComponets/modalDetallePago.php'; ?>
    <?php require_once __DIR__ . '/solicitudesCompra/imprimirModal.php'; ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
    <?php require_once __DIR__ . '/solicitudesCompra/ModalSolicitud.php'; ?>

    <script>
        // Conectar el input personalizado al buscador global de DataTables en tiempo real
        $('#buscadorGlobal').on('keyup input', function () {
            table.search(this.value).draw();
        });
        function resetearTablaEgresos() {
            // 1. Limpiar localStorage de DataTables
            Object.keys(localStorage).forEach(k => {
                if (k.startsWith('DataTables_egresosTabla')) localStorage.removeItem(k);
            });
            localStorage.setItem('egresosStateVersion', 'v2');

            // 2. Si la tabla está inicializada, limpiar estado en memoria y redibujar
            if (window.table && typeof window.table.state === 'function') {
                window.table.state.clear();
                window.table.search('').columns().visible(true).draw();
            }

            // 3. Feedback visual
            Swal.fire({
                icon: 'success',
                title: 'Tabla restablecida',
                text: 'Se limpiaron las preferencias guardadas',
                timer: 1500,
                showConfirmButton: false
            });
        }
        var table = $('#egresosTabla').DataTable({
            language: {
                url: "https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json",
                emptyTable: `
            <div class="text-center py-4 text-body-secondary">
                <i class="bi bi-inbox h1 d-block opacity-25 mb-2"></i>
                No se encontraron movimientos registrados.
            </div>
        `
            },

            // 🔹 DESACTIVAR stateSave — así el order:[[3,'desc']] SIEMPRE se aplica
            stateSave: false,

            lengthChange: false,

            order: [[3, 'desc']],
            columnDefs: [
                { orderable: false, targets: [9, 10] },
                // 🔹 Cambiado a 'num' porque data-order ahora es un timestamp unix
                { targets: 3, type: 'num' }
            ],

            paging: false,
            scrollY: '60vh',
            scrollCollapse: true,
            scrollX: true,
            responsive: false,

            dom: '<"dt-buttons-source"B>' +
                '<"row"<"col-12"tr>>' +
                '<"row mt-3"<"col-md-12 text-muted small"i>>',

            buttons: [
                {
                    extend: 'colvis',
                    text: '<i class="bi bi-layout-columns me-1"></i> Columnas',
                    className: 'btn btn-success btn-sm dropdown-toggle shadow-none px-3',
                    columns: ':not(:last-child)',
                    attr: {
                        style: 'border-radius: 10px; height: 31px; font-size: 0.8rem; display: flex; align-items: center; justify-content: center;'
                    }
                }
            ],

            initComplete: function () {
                this.api().buttons().container().appendTo('#contenedorBotonColumnas');
            }
        });
        window.DATA_COMPRAS = {
            productos: <?php echo json_encode($productos); ?>,
            almacenes: <?php echo json_encode($almacenes); ?>
        };
    </script>

    <script>
        function imprimirTablaPDF(tablaId = 'egresosTabla') {
            const tablaOriginal = document.getElementById(tablaId);

            if (!tablaOriginal) {
                console.error(`No se encontró la tabla con el ID: ${tablaId}`);
                return;
            }

            const tablaClonada = tablaOriginal.cloneNode(true);

            tablaClonada.querySelectorAll('tr').forEach(row => {
                if (row.lastElementChild) {
                    row.lastElementChild.remove();
                }
            });

            tablaClonada.querySelectorAll('button, .dropdown-menu, script').forEach(el => el.remove());

            tablaClonada.querySelectorAll('td[colspan]').forEach(td => {
                const cs = parseInt(td.getAttribute('colspan')) || 1;
                td.setAttribute('colspan', Math.max(1, cs - 1));
            });

            const ventanaImpresion = window.open('', '_blank', 'width=1000,height=750');

            const contenidoHTML = `
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Egresos</title>
            <style>
                @page { size: A4 landscape; margin: 8mm; }
                * {
                    box-sizing: border-box;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
                body {
                    font-family: Arial, Helvetica, sans-serif;
                    color: #111;
                    margin: 0;
                    padding: 0;
                    font-size: 8.5pt;
                    line-height: 1.1;
                }
                .header-reporte {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-end;
                    border-bottom: 1.5pt solid #2c3e50;
                    padding-bottom: 4px;
                    margin-bottom: 8px;
                }
                .header-reporte h2 {
                    margin: 0;
                    color: #2c3e50;
                    font-size: 13pt;
                    text-transform: uppercase;
                    letter-spacing: -0.3px;
                }
                .header-reporte .meta-info { font-size: 8pt; color: #555; }
                table {
                    width: 100% !important;
                    max-width: 100% !important;
                    table-layout: fixed;
                    border-collapse: collapse;
                    word-wrap: break-word;
                    overflow-wrap: break-word;
                }
                th, td {
                    padding: 4px 3px !important;
                    vertical-align: middle;
                    border-bottom: 1px solid #d1d5db;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }
                th {
                    background-color: #f1f5f9 !important;
                    color: #1e293b;
                    font-size: 7.5pt;
                    font-weight: bold;
                    text-transform: uppercase;
                    border-bottom: 1.5pt solid #94a3b8;
                }
                th:nth-child(1), td:nth-child(1) { width: 4%; text-align: center; }
                th:nth-child(2), td:nth-child(2) { width: 12%; }
                th:nth-child(3), td:nth-child(3) { width: 8%; text-align: center; }
                th:nth-child(4), td:nth-child(4) { width: 9%; }
                th:nth-child(5), td:nth-child(5) { width: 8%; text-align: center; }
                th:nth-child(6), td:nth-child(6) { width: 22%; }
                th:nth-child(7), td:nth-child(7) { width: 5%; text-align: center; }
                th:nth-child(8), td:nth-child(8) { width: 10%; text-align: right; }
                th:nth-child(9), td:nth-child(9) { width: 9%; text-align: center; }
                th:nth-child(10), td:nth-child(10) { width: 7%; text-align: center; }
                th:nth-child(11), td:nth-child(11) { width: 6%; text-align: center; }
                tbody tr:nth-child(even) { background-color: #f8fafc !important; }
                .text-center { text-align: center !important; }
                .text-end { text-align: right !important; }
                .fw-bold { font-weight: bold !important; }
                .btn, .dropdown, button, i.bi-folder2-open { display: none !important; }
                .footer-reporte {
                    margin-top: 10px;
                    display: flex;
                    justify-content: space-between;
                    font-size: 7.5pt;
                    color: #64748b;
                }
                @media print {
                    html, body { width: 100%; height: 100%; }
                }
            </style>
        </head>
        <body>
            <div class="header-reporte">
                <div><h2>Reporte de Movimientos de Egreso</h2></div>
                <div class="meta-info">
                    Impreso el: ${new Date().toLocaleDateString('es-MX')} ${new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' })}
                </div>
            </div>
            ${tablaClonada.outerHTML}
            <div class="footer-reporte">
                <span>cfsistem - Control Financiero</span>
                <span>Página 1 de 1</span>
            </div>
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(function() { window.close(); }, 300);
                };
            <\/script>
        </body>
        </html>
    `;

            ventanaImpresion.document.open();
            ventanaImpresion.document.write(contenidoHTML);
            ventanaImpresion.document.close();
        }

        function exportarTablaCSV(tablaId = 'egresosTabla', nombreArchivo = 'Reporte_Egresos') {
            const tablaOriginal = document.getElementById(tablaId);
            if (!tablaOriginal) {
                console.error(`No se encontró la tabla con el ID: ${tablaId}`);
                return;
            }

            const filas = tablaOriginal.querySelectorAll('tr');
            const lineasCSV = [];

            filas.forEach(fila => {
                const celdas = fila.querySelectorAll('th, td');
                if (celdas.length === 0) return;

                const valoresFila = [];
                for (let i = 0; i < celdas.length - 1; i++) {
                    let texto = celdas[i].innerText || celdas[i].textContent || '';
                    texto = texto.replace(/\r?\n|\r/g, ' ').replace(/\s+/g, ' ').trim();
                    texto = texto.replace(/"/g, '""');
                    valoresFila.push(`"${texto}"`);
                }
                lineasCSV.push(valoresFila.join(','));
            });

            const contenidoCSV = lineasCSV.join('\n');
            const blob = new Blob(['\uFEFF' + contenidoCSV], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const enlace = document.createElement('a');
            const fecha = new Date().toISOString().slice(0, 10);

            enlace.href = url;
            enlace.download = `${nombreArchivo}_${fecha}.csv`;
            document.body.appendChild(enlace);
            enlace.click();
            document.body.removeChild(enlace);
            URL.revokeObjectURL(url);
        }

        (function () {
            document.addEventListener('DOMContentLoaded', function () {
                const f = {
                    form: document.getElementById('formFiltros'),
                    periodo: document.getElementById('filtro_rapido'),
                    desde: document.getElementById('fecha_desde'),
                    hasta: document.getElementById('fecha_hasta'),
                    almacen: document.getElementById('almacen_filtro'),
                    tipo: document.getElementById('tipo_filtro'),
                    categoria: document.getElementById('categoria_gasto_filtro'),
                    deuda: document.getElementById('deuda_filtro'),
                    metodo: document.getElementById('metodo_filtro'),
                    cont_cat: document.getElementById('contenedor_categoria')
                };

                const enviar = () => {
                    if (!f.form) return;
                    if (f.desde) f.desde.disabled = false;
                    if (f.hasta) f.hasta.disabled = false;
                    f.form.submit();
                };

                const toggleCategoria = () => {
                    if (!f.tipo || !f.cont_cat) return;
                    if (f.tipo.value === 'gasto') {
                        f.cont_cat.classList.remove('d-none');
                    } else {
                        f.cont_cat.classList.add('d-none');
                        if (f.categoria) f.categoria.value = "0";
                    }
                };

                if (f.periodo) {
                    f.periodo.addEventListener('change', function () {
                        const esPerso = this.value === 'personalizado';
                        const divs = document.querySelectorAll('.div-fechas');
                        const inputs = document.querySelectorAll('.div-fechas input');

                        divs.forEach(div => esPerso ? div.classList.remove('d-none') : div.classList.add('d-none'));
                        inputs.forEach(i => {
                            i.disabled = !esPerso;
                            if (!esPerso) i.value = '';
                        });

                        if (!esPerso) enviar();
                    });
                }

                [f.almacen, f.deuda, f.metodo, f.categoria].forEach(el => {
                    if (el) el.addEventListener('change', enviar);
                });

                if (f.tipo) {
                    f.tipo.addEventListener('change', () => {
                        toggleCategoria();
                        enviar();
                    });
                }

                [f.desde, f.hasta].forEach(el => {
                    if (!el) return;
                    el.addEventListener('change', () => {
                        if (f.periodo) f.periodo.value = 'personalizado';
                        if (f.desde.value && f.hasta.value) enviar();
                    });
                });

                toggleCategoria();
            });
        })();

        (function () {
            $(document).on('hidden.bs.modal', '.modal', function () {
                if ($('.modal.show').length === 0) {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('padding-right', '');
                } else {
                    $('body').addClass('modal-open');
                }
            });
        })();

        function confirmarCancelacionCompra(id, folio) {
            Swal.fire({
                title: `¿Anular Compra ${folio}?`,
                text: "Se restará el stock y se eliminarán los lotes. Acción irreversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, anular',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Procesando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    $.ajax({
                        url: '../controllers/egresosController.php?action=cancelarCompra',
                        type: 'POST',
                        data: { id: id },
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire('¡Anulada!', res.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Atención', res.message, 'error');
                            }
                        },
                        error: function (xhr) {
                            console.error(xhr.responseText);
                            Swal.fire('Error', 'No se pudo procesar la cancelación.', 'error');
                        }
                    });
                }
            });
        }

        function confirmarCancelacionGasto(id, folio) {
            Swal.fire({
                title: `¿Anular Gasto: ${folio}?`,
                text: "Por favor, escribe la razón de la cancelación:",
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Escribe aquí la razón...',
                showCancelButton: true,
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Regresar',
                inputValidator: (value) => { if (!value) return '¡La razón es obligatoria!'; }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Procesando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    $.ajax({
                        url: '../controllers/egresosController.php?action=cancelarGasto',
                        method: 'POST',
                        data: { id: id, razon: result.value },
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire('¡Anulado!', res.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function (xhr) {
                            console.error(xhr.responseText);
                            Swal.fire('Error Crítico', 'Consulta la consola (F12).', 'error');
                        }
                    });
                }
            });
        }

        function subirDocumentoCompra(compra_id, folio, documento_actual = '', tipo) {
            console.log('gasto');

            Swal.fire({
                title: 'Documento de Compra',
                html: `
            <div class="text-start">
                <label class="fw-bold small mb-2">Subir / Reemplazar documento</label>
                <input type="file" id="swal_file_doc" class="form-control mb-2" accept=".pdf,image/*">
            </div>
        `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                confirmButtonColor: '#198754',
                focusConfirm: false,

                preConfirm: async () => {
                    const fileInput = document.getElementById('swal_file_doc');
                    const file = fileInput?.files[0];

                    if (!file) {
                        Swal.showValidationMessage('Selecciona un archivo');
                        return false;
                    }

                    const formData = new FormData();
                    formData.append('action', 'subirDocumento');
                    formData.append('compra_id', compra_id);
                    formData.append('folio', folio);
                    formData.append('documento', file);
                    formData.append('tipo', tipo);

                    try {
                        const response = await fetch('/cfsistem/app/controllers/egresosController.php?action=subirDocumento', {
                            method: 'POST',
                            body: formData
                        });

                        const text = await response.text();
                        console.log('RESPUESTA CRUDA:', text);

                        let res;
                        try {
                            res = JSON.parse(text);
                        } catch (e) {
                            throw new Error('El servidor no devolvió JSON válido');
                        }

                        if (!res.success) {
                            throw new Error(res.message || 'Error al subir archivo');
                        }

                        return res;
                    } catch (err) {
                        Swal.showValidationMessage(err.message);
                        return false;
                    }
                }
            }).then(result => {
                if (!result.isConfirmed || !result.value) return;

                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Documento actualizado correctamente',
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                if (typeof cargarCompras === 'function') {
                    cargarCompras();
                }
            });
        }

        function eliminarDocumento(id) {
            console.log('gasto');

            Swal.fire({
                title: 'Eliminar Documento',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                confirmButtonColor: '#ed0909',
                focusConfirm: false,

                preConfirm: async () => {
                    const formData = new FormData();
                    formData.append('id', id);

                    try {
                        const response = await fetch('/cfsistem/app/controllers/egresosController.php?action=eliminarDocumento', {
                            method: 'POST',
                            body: formData
                        });

                        const text = await response.text();
                        console.log('RESPUESTA CRUDA:', text);

                        let res;
                        try {
                            res = JSON.parse(text);
                        } catch (e) {
                            throw new Error('El servidor no devolvió JSON válido');
                        }

                        if (!res.success) {
                            throw new Error(res.message || 'Error al subir archivo');
                        }

                        return res;
                    } catch (err) {
                        Swal.showValidationMessage(err.message);
                        return false;
                    }
                }
            }).then(result => {
                if (!result.isConfirmed || !result.value) return;

                Swal.fire({
                    icon: 'success',
                    title: 'Eliminado',
                    text: 'Documento eliminado correctamente',
                    timer: 1800,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                if (typeof cargarCompras === 'function') {
                    cargarCompras();
                }
            });
        }
        // Requiere antes:



        const URL_GASTOS = '/cfsistem/app/controllers/egresosController.php?action=obtenerGastos';

        // Lee los filtros de la pantalla y pide los gastos al controlador
        async function obtenerGastos() {
            const valor = (id, defecto = '') => document.getElementById(id)?.value || defecto;

            // Gastos no aplica si se pide otro tipo o se filtra por deuda
            if (!['todos', 'gasto'].includes(valor('tipo_filtro', 'todos')) || valor('deuda_filtro', 'todos') !== 'todos') {
                return [];
            }

            const params = new URLSearchParams({
                almacen_id: valor('almacen_filtro', 0),
                categoria_gasto_id: valor('categoria_gasto_filtro', 0),
                metodo_filtro: valor('metodo_filtro', 'todos')
            });
            if (valor('fecha_desde')) params.set('desde', valor('fecha_desde'));
            if (valor('fecha_hasta')) params.set('hasta', valor('fecha_hasta'));

            // La dirección ya trae "?action=...", por eso se une con "&"
            const resp = await fetch(`${URL_GASTOS}&${params}`);
            if (!resp.ok) throw new Error(`HTTP ${resp.status}`);

            const json = await resp.json();
            if (!json.success) throw new Error(json.message);
            return json.data;
        }

        // Función principal: consulta y descarga el Excel
        async function generarExcelGastos() {
            try {
                await exportarGastosExcel(await obtenerGastos());
            } catch (error) {
                console.error(error);
                alert('No se pudo generar el Excel: ' + error.message);
            }
        }

        function crearLibroGastos(ExcelJS, gastos) {
            const wb = new ExcelJS.Workbook();
            const detalle = wb.addWorksheet('Detalle');
            const resumen = wb.addWorksheet('Resumen');
            const moneda = '"$"#,##0.00';

            const encabezado = (fila) => fila.eachCell((c) => {
                c.font = { bold: true, color: { argb: 'FFFFFFFF' } };
                c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1F4E78' } };
            });

            const grupos = {};
            gastos.forEach((g) => {
                const cat = g.categoria_nombre || 'Sin categoría';
                (grupos[cat] = grupos[cat] || []).push(g);
            });
            const categorias = Object.keys(grupos).sort((a, b) => a.localeCompare(b, 'es'));

            // ---------- Hoja Detalle ----------
            // 8 columnas: Folio, Fecha, Beneficiario, Descripcion, Almacén, Método, Estado, Total
            detalle.columns = [14, 18, 42, 40, 16, 14, 16, 16].map((width) => ({ width }));
            const subtotales = [];

            const filtro = (id) => typeof document !== 'undefined' ? document.getElementById(id)?.value : '';
            const dmy = (f) => f ? f.split('-').reverse().join('/') : '';
            const fechas = gastos.map((g) => g.fecha.slice(0, 10)).sort();
            detalle.addRow(['REPORTE DE GASTOS']).font = { bold: true, size: 16 };
            detalle.addRow([`Periodo: ${dmy(filtro('fecha_desde') || fechas[0])} al ${dmy(filtro('fecha_hasta') || fechas[fechas.length - 1])}`]);
            detalle.addRow([`Generado: ${new Date().toLocaleDateString('es-MX')}`]);
            detalle.addRow([]);

            categorias.forEach((cat) => {
                const titulo = detalle.addRow([cat]);
                titulo.font = { bold: true, size: 13 };
                encabezado(detalle.addRow(['Folio', 'Fecha', 'Beneficiario', 'Descripcion', 'Almacén', 'Método', 'Estado', 'Total']));

                const inicio = detalle.rowCount + 1;
                let suma = 0;

                grupos[cat]
                    .sort((a, b) => a.fecha.localeCompare(b.fecha))
                    .forEach((g) => {
                        const monto = Number(g.total) || 0;
                        suma += monto;
                        const fila = detalle.addRow([
                            g.folio,
                            new Date(g.fecha.replace(' ', 'T') + 'Z'),
                            g.entidad,
                            g.detalle_descripciones,
                            g.almacen_nombre,
                            g.metodo_pago,
                            g.estado,
                            monto
                        ]);
                        fila.getCell(2).numFmt = 'dd/mm/yyyy hh:mm';
                        fila.getCell(8).numFmt = moneda;
                    });

                const sub = detalle.addRow([]);
                sub.getCell(6).value = 'Subtotal';
                sub.getCell(8).value = { formula: `SUM(H${inicio}:H${sub.number - 1})`, result: suma };
                sub.getCell(8).numFmt = moneda;
                sub.font = { bold: true };
                subtotales.push({ cat, cantidad: grupos[cat].length, suma, celda: `H${sub.number}` });
                detalle.addRow([]);
                detalle.addRow([]);
            });

            const totalGeneral = subtotales.reduce((t, s) => t + s.suma, 0);

            const fin = detalle.addRow([]);
            fin.getCell(6).value = 'TOTAL GENERAL';
            fin.getCell(8).value = { formula: subtotales.map((s) => s.celda).join('+'), result: totalGeneral };
            fin.getCell(8).numFmt = moneda;
            fin.font = { bold: true, size: 13 };

            // ---------- Hoja Resumen ----------
            resumen.columns = [36, 14, 18, 14].map((width) => ({ width }));
            encabezado(resumen.addRow(['Categoría', 'No. gastos', 'Total', '% del total']));
            const filaTotal = subtotales.length + 2;

            subtotales.forEach((s) => {
                const n = resumen.rowCount + 1;
                const fila = resumen.addRow([
                    s.cat,
                    s.cantidad,
                    { formula: `Detalle!${s.celda}`, result: s.suma },
                    { formula: `IF($C$${filaTotal}=0,0,C${n}/$C$${filaTotal})`, result: totalGeneral ? s.suma / totalGeneral : 0 }
                ]);
                fila.getCell(3).numFmt = moneda;
                fila.getCell(4).numFmt = '0.0%';
            });

            const total = resumen.addRow([
                'TOTAL GENERAL',
                { formula: `SUM(B2:B${filaTotal - 1})`, result: gastos.length },
                { formula: `SUM(C2:C${filaTotal - 1})`, result: totalGeneral },
                { formula: `SUM(D2:D${filaTotal - 1})`, result: totalGeneral ? 1 : 0 }
            ]);
            total.font = { bold: true };
            total.getCell(3).numFmt = moneda;
            total.getCell(4).numFmt = '0.0%';

            return wb;
        }
        async function exportarGastosExcel(gastos) {
            if (!gastos || gastos.length === 0) {
                alert('No hay gastos para exportar con esos filtros.');
                return;
            }

            const wb = crearLibroGastos(ExcelJS, gastos);
            const buffer = await wb.xlsx.writeBuffer();
            const url = URL.createObjectURL(new Blob([buffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            }));

            const a = document.createElement('a');
            a.href = url;
            a.download = `gastos_${new Date().toISOString().slice(0, 10)}.xlsx`;
            a.click();
            URL.revokeObjectURL(url);
        }
    </script>

</body>

</html>
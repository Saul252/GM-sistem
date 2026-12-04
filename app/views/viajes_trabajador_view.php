<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logística | Cf System</title>
    <link rel="icon" type="image/png" href="/cfsistem/public/assets/logo.png">

    <link rel="shortcut icon" href="/cfsistem/public/assets/logo.ico" type="image/x-icon">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>

    <style>
        :root {

            --apple-blue: #007aff;
        }

        body {
            background-color: var(--apple-bg);
            font-family: -apple-system, sans-serif;
        }

        .main-content {
            margin-left: 260px;
            padding: 80px 20px;
        }

        .glass-card {

            backdrop-filter: blur(15px);
            border-radius: 20px;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        . {

            border-radius: 10px;
            padding: 10px;
        }

        .table thead th {

            font-size: 11px;
            color: #8e8e93;

        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }

        .velo-tema {
            --velo-bg: rgba(255, 255, 255, 0.72);
            --velo-borde: rgba(15, 23, 42, 0.08);
            background-color: var(--velo-bg);
            border: 1px solid var(--velo-borde);
            border-radius: 16px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        /* Soporte automático si el tema oscuro viene por Bootstrap 5.3 o atributo/clase */
        [data-bs-theme="dark"] .velo-tema,
        .dark-mode .velo-tema,
        .theme-dark .velo-tema {
            --velo-bg: rgba(15, 23, 42, 0.72);
            --velo-borde: rgba(255, 255, 255, 0.12);
        }

        @media (prefers-color-scheme: dark) {
            :root:not([data-bs-theme="light"]) .velo-tema {
                --velo-bg: rgba(15, 23, 42, 0.72);
                --velo-borde: rgba(255, 255, 255, 0.12);
            }
        }
    </style>
</head>

<body>

    <?php renderizarLayout($paginaActual); ?>

    <main class="main-content">
        <div class="velo-tema">
            <div class="container-fluid">

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <h1 class="fw-bold m-0">Logística</h1>
                        <p class="text-secondary m-0">Control de viajes y personal</p>
                    </div>
                </div>

                <!-- FILTROS -->
                <div class="velo-tema p-4 mb-4">
                    <form id="formFiltros" class="row g-2 align-items-end">
                        <?php
                        $hoy = date('Y-m-d');
                        $inicioSemana = date('Y-m-d', strtotime('monday this week'));
                        ?>

                        <!-- Inicio -->
                        <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-xl">
                            <label for="fecha_inicio"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 d-block"
                                style="font-size: 0.7rem;">Inicio</label>
                            <input type="date" id="fecha_inicio" value="<?= $inicioSemana ?>"
                                class="form-control form-control-sm rounded-3 shadow-sm">
                        </div>

                        <!-- Fin -->
                        <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-xl">
                            <label for="fecha_fin"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 d-block"
                                style="font-size: 0.7rem;">Fin</label>
                            <input type="date" id="fecha_fin" value="<?= $hoy ?>"
                                class="form-control form-control-sm rounded-3 shadow-sm">
                        </div>

                        <!-- Almacén / Sucursal -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl">
                            <label for="almacen_select"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 text-truncate d-block"
                                style="font-size: 0.7rem;">
                                Almacén / Sucursal
                            </label>
                            <select id="almacen_select" class="form-select form-select-sm rounded-3 shadow-sm"
                                <?= ($almacen_sesion != 0) ? 'disabled' : '' ?>>
                                <?php if ($almacen_sesion == 0): ?>
                                    <option value="0">Todas las sucursales</option>
                                <?php endif; ?>

                                <?php if (isset($listaAlmacenes)): ?>
                                    <?php foreach ($listaAlmacenes as $alm): ?>
                                        <option value="<?= $alm['id'] ?>" <?= ($almacen_sesion == $alm['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($alm['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>

                            <?php if ($almacen_sesion != 0): ?>
                                <input type="hidden" id="almacen" value="<?= $almacen_sesion ?>">
                            <?php endif; ?>
                        </div>

                        <!-- Chofer -->
                        <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-xl">
                            <label for="chofer"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 d-block"
                                style="font-size: 0.7rem;">Chofer</label>
                            <input type="text" id="chofer" class="form-control form-control-sm rounded-3 shadow-sm"
                                placeholder="Nombre...">
                        </div>

                        <!-- Ayudante -->
                        <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl">
                            <label for="ayudante"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 d-block"
                                style="font-size: 0.7rem;">Ayudante</label>
                            <input type="text" id="ayudante" class="form-control form-control-sm rounded-3 shadow-sm"
                                placeholder="Nombre...">
                        </div>

                        <!-- Estado -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl">
                            <label for="estado"
                                class="small fw-semibold text-body-secondary text-uppercase mb-1 d-block"
                                style="font-size: 0.7rem;">Estado</label>
                            <select id="estado" class="form-select form-select-sm rounded-3 shadow-sm">
                                <option value="">Todos</option>
                                <option value="PENDIENTE">Pendiente</option>
                                <option value="FINALIZADO">Finalizado</option>
                            </select>
                        </div>

                        <!-- Botón Consultar -->
                        <div class="col-12 col-md-12 col-lg-4 col-xl-auto d-grid">
                            <button type="button" onclick="AppLogistica.cargar()"
                                class="btn btn-sm btn-primary rounded-3 shadow-sm fw-semibold px-3 text-nowrap">
                                <i class="bi bi-search me-1"></i> Consultar
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RESUMEN PERSONAL -->
                <div class="glass-card p-3 p-md-4 mb-4 rounded-4">
                    <h6 class="fw-bold mb-3">Viajes por Personal</h6>
                    <div class="table-responsive tabla-scroll-contenedor" style="max-height: 280px;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="sticky-top bg-body-tertiary z-1">
                                <tr>
                                    <th>Empleado</th>
                                    <th>Almacén</th>
                                    <th>Total Viajes</th>
                                </tr>
                            </thead>
                            <tbody id="tabla_personal"></tbody>
                        </table>
                    </div>
                </div>

                <!-- VIAJES -->
                <div class="glass-card p-3 p-md-4 rounded-4">
                    <h6 class="fw-bold mb-3">Listado de Viajes</h6>
                    <div class="table-responsive tabla-scroll-contenedor" style="max-height: 450px;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="sticky-top bg-body-tertiary z-1">
                                <tr>
                                    <th>Almacén</th>
                                    <th>Folio</th>
                                    <th>Fecha</th>
                                    <th>Chofer</th>
                                    <th>Ayudantes</th>
                                    <th>Unidad</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody id="tabla_viajes"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const AppLogistica = {

            url: '/cfsistem/app/controllers/viajesTrabajadoresController.php',

            cargar: function () {
                let almacen = 0;

                // 🔥 si existe hidden (cuando está bloqueado)
                if ($('#almacen').length) {
                    almacen = $('#almacen').val();
                } else {
                    almacen = $('#almacen_select').val();
                }

                const params = {
                    action: 'listarViajes',
                    fecha_inicio: $('#fecha_inicio').val(),
                    fecha_fin: $('#fecha_fin').val(),
                    almacen: almacen,
                    chofer: $('#chofer').val(),
                    ayudante: $('#ayudante').val(),
                    estado: $('#estado').val()
                };

                $.getJSON(this.url, params, (res) => {

                    if (res.success) {
                        this.renderViajes(res.data);
                        console.log(res.data);
                    }

                });
                const parametros2 = {
                    action: 'getEstadisticas',

                    fecha_inicio: $('#fecha_inicio').val(),
                    fecha_fin: $('#fecha_fin').val(),
                    almacen: almacen,
                    chofer: $('#chofer').val(),
                    ayudante: $('#ayudante').val(),
                    estado: $('#estado').val()
                };

                // 🔥 segunda consulta
                $.getJSON(this.url, parametros2, (res) => {

                    if (res.success) {
                        this.renderPersonal(res.data);
                    }

                });
            },

            renderViajes: function (data) {

                let html = '';

                if (!data.length) {
                    html = `<tr><td colspan="6" class="text-center text-body-secondary">Sin datos</td></tr>`;
                }

                data.forEach(v => {
                    html += `
                <tr>
                                    <td class="fw-bold">${v.almacenOrigen}</td>
                    <td class="fw-bold">${v.folio_viaje}</td>
                    <td>${v.fecha_viaje}</td>
                    <td>${v.nombre_chofer || '-'}</td>
                    <td>${v.ayudantes || '-'}</td>
                    <td>${v.unidad_nombre || '-'}</td>
                    <td>${v.estatus_logistico}</td>
                </tr>
            `;
                });

                $('#tabla_viajes').html(html);
            },

            renderPersonal: function (data) {

                let html = '';

                data.forEach(p => {
                    html += `
                <tr>
                    <td>${p.nombre}</td>
                    <td>${p.almacenes}</td>
                    <td class="fw-bold">${p.total_viajes}</td>
                </tr>
            `;
                });

                $('#tabla_personal').html(html);
            }

        };

        $(document).ready(() => {
            AppLogistica.cargar();
        });

    </script>

</body>

</html>
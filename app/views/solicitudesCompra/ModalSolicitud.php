<div class="modal fade" id="modalSolicitud" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-custom">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="formSolicitud" class="d-flex flex-column h-100">
                <!-- Encabezado -->
                <div class="modal-header border-0 pt-4 px-4 align-items-center flex-shrink-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-3 p-2 me-3 shadow-sm">
                            <i class="bi bi-file-earmark-plus fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Nueva Solicitud de Compra</h4>
                            <p class="text-body-secondary small mb-0">Complete los datos para requerir materiales al
                                almacén</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body px-4 flex-grow-1 overflow-auto d-flex flex-column">
                    <!-- Fila de Controles -->
                    <div
                        class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3 mb-4 p-4 rounded-4 shadow-sm align-items-end border flex-shrink-0">

                        <!-- 1. Almacén de Cargo -->
                        <div class="col min-w-0">
                            <label for="almacen_id"
                                class="form-label form-label-custom mb-1 text-uppercase tracking-wider text-truncate d-block">
                                <i class="bi bi-box-seam me-1 text-primary"></i> Almacén de Cargo
                            </label>

                            <?php $es_admin = ($_SESSION['rol_id'] == 1 || $_SESSION['almacen_id'] == 0); ?>

                            <div class="input-group input-group-fixed flex-nowrap w-100">
                                <select id="almacen_id"
                                    name="<?= $es_admin ? 'almacen_id' : 'almacen_id_cabecera_visual' ?>"
                                    class="form-select border-slate-200 control-fixed-height" <?= !$es_admin ? 'disabled' : '' ?> required>

                                    <?php if ($es_admin): ?>
                                        <option value="">Seleccionar ubicación...</option>
                                    <?php endif; ?>

                                    <?php foreach ($almacenes as $a): ?>
                                        <option value="<?= $a['id'] ?>" <?= ($a['id'] == $_SESSION['almacen_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($a['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php if (!$es_admin): ?>
                                    <span
                                        class="input-group-text text-body-secondary border-slate-200 control-fixed-height flex-shrink-0"
                                        title="Privilegios de sede actual">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!$es_admin): ?>
                                <input type="hidden" name="almacen_id_cabecera" value="<?= $_SESSION['almacen_id'] ?>">
                            <?php endif; ?>
                        </div>

                        <!-- 2. Proveedor Sugerido -->
                        <div class="col min-w-0">
                            <label for="proveedor_id"
                                class="form-label form-label-custom mb-1 text-uppercase tracking-wider text-truncate d-block">
                                <i class="bi bi-truck me-1 text-primary"></i> Proveedor Sugerido
                            </label>
                            <div class="input-group input-group-fixed flex-nowrap w-100">
                                <select name="proveedor_id" id="proveedor_id"
                                    class="form-select border-slate-200 control-fixed-height" required>
                                    <option value="">Seleccionar proveedor...</option>
                                    <?php foreach ($proveedores as $p): ?>
                                        <option value="<?= $p['id'] ?>"
                                            data-razon="<?= htmlspecialchars($p['razon_social'] ?? '') ?>">
                                            <?= htmlspecialchars($p['nombre_comercial']) ?>
                                            <?= !empty($p['razon_social']) ? ' | ' . htmlspecialchars($p['razon_social']) : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button
                                    class="btn btn-outline-success px-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                    type="button" onclick="abrirModalNuevoProveedor()" title="Nuevo Proveedor">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                        </div>

                        <!-- 3. Ubicación / Sucursal -->
                        <div class="col min-w-0">
                            <label for="ubicacion_proveedor_id"
                                class="form-label form-label-custom mb-1 text-uppercase tracking-wider text-truncate d-block">
                                <i class="bi bi-geo-alt me-1 text-primary"></i> Ubicación / Sucursal
                            </label>
                            <div class="input-group input-group-fixed flex-nowrap w-100">
                                <select name="ubicacion_proveedor_id" id="ubicacion_proveedor_id"
                                    class="form-select select2-modal border-slate-200 control-fixed-height" required>
                                    <option value="">Seleccione un proveedor primero...</option>
                                </select>
                                <button
                                    class="btn btn-outline-primary px-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                    type="button" onclick="abrirGestionUbicacionesActual()"
                                    title="Administrar Ubicaciones">
                                    <i class="bi bi-gear"></i>
                                </button>
                            </div>
                        </div>

                        <!-- 4. Añadir Producto -->
                        <div class="col min-w-0">
                            <label for="buscadorProductos"
                                class="form-label form-label-custom mb-1 text-uppercase tracking-wider text-truncate d-block">
                                <i class="bi bi-search me-1 text-primary"></i> Añadir Producto
                            </label>
                            <div class="input-group input-group-fixed flex-nowrap w-100">
                                <select id="buscadorProductos"
                                    class="form-select select2-modal border-slate-200 control-fixed-height">
                                    <option value="">Escribe SKU o nombre...</option>
                                    <?php foreach ($listaProductos as $pr): ?>
                                        <option value="<?= $pr['producto_id'] ?>"
                                            data-nombre="<?= htmlspecialchars($pr['nombre']) ?>"
                                            data-sku="<?= htmlspecialchars($pr['sku']) ?>"
                                            data-um="<?= htmlspecialchars($pr['unidad_medida']) ?>"
                                            data-ur="<?= htmlspecialchars($pr['unidad_reporte']) ?>"
                                            data-factor="<?= $pr['factor_conversion'] ?? 1 ?>">
                                            [<?= htmlspecialchars($pr['sku']) ?>]
                                            <?= htmlspecialchars($pr['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="button"
                                    class="btn btn-primary d-flex align-items-center justify-content-center px-3 flex-shrink-0"
                                    onclick="abrirModalProducto()" title="Agregar nuevo producto">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    <span class="fw-medium">Nuevo</span>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Tabla de Detalle -->
                    <div class="table-responsive tabla-scroll-detalle border rounded-4 flex-grow-1 d-flex flex-column"
                        style="min-height: 220px;">
                        <table class="table table-hover align-middle mb-0" id="tablaDetalle">
                            <thead class="sticky-top">
                                <tr class="text-body-secondary small text-uppercase">
                                    <th class="ps-4" style="width: 35%;">Producto</th>
                                    <th style="width: 15%;">Cantidad</th>
                                    <th style="width: 20%;">Presentación / Unidad</th>
                                    <th class="text-end" style="width: 10%;">P. Unitario</th>
                                    <th class="text-end" style="width: 10%;">Precio</th>
                                    <th style="width: 10%;" class="text-end pe-4">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                        <div id="emptyState" class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-cart-plus opacity-25" style="font-size: 3.5rem;"></i>
                            </div>
                            <p class="fw-medium mb-1">La lista está vacía</p>
                            <small class="text-body-secondary">Utiliza el buscador de arriba para añadir
                                artículos</small>
                        </div>

                        <!-- Fila externa debajo de la tabla alineada a las columnas -->
                        <div
                            class="d-flex align-items-center bg-dark bg-gradient text-white mt-auto px-2 py-2 border-top">
                            <div class="ps-4 text-end fw-bold text-uppercase small text-white-50"
                                style="width: 80%; letter-spacing: 0.8px;">
                                Costo Total de Compra
                            </div>
                            <div class="text-end pe-2" style="width: 10%;">
                                <div id="costoTotalCompra" class="fw-bolder text-success"
                                    style="font-size: 1.5rem; line-height: 1.1;">
                                    $0.00
                                </div>
                            </div>
                            <div style="width: 10%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-0 p-4 d-flex justify-content-between align-items-center flex-shrink-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="btn btn-primary rounded-pill px-5 py-2.5 fw-bold shadow-sm d-flex align-items-center">
                        <i class="bi bi-check2-circle fs-5 me-2"></i> Confirmar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* 90% de ancho y 80% de alto en escritorio */
    .modal-dialog-custom {
        width: 96vw !important;
        max-width: 96vw !important;
        height: 80vh !important;
        margin: auto !important;
    }

    .modal-dialog-custom .modal-content {
        height: 100%;
    }

    @media (max-width: 991.98px) {
        .modal-dialog-custom {
            width: 96vw !important;
            max-width: 96vw !important;
            height: 90vh !important;
        }
    }

    :root {
        --control-height: 42px;
        --border-color: #dee2e6;
        --bg-input: #ffffff;
    }

    .min-w-0 {
        min-width: 0 !important;
    }

    .min-w-200 {
        min-width: 200px;
    }

    .form-label-custom {
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        color: #6c757d !important;
        letter-spacing: 0.5px !important;
    }

    /* Forzar límites en Input Groups */
    .input-group-fixed {
        width: 100% !important;
        max-width: 100% !important;
    }

    .input-group-fixed .select2-container {
        flex: 1 1 auto !important;
        width: 1% !important;
        min-width: 0 !important;
    }

    /* Alturas homogéneas */
    .control-fixed-height,
    .modal-body .form-select,
    .modal-body .input-group-fixed .btn {
        height: var(--control-height) !important;
    }

    /* Reglas estrictas Select2 */
    .modal-body .select2-container--bootstrap-5 .select2-selection,
    .modal-body .select2-container .select2-selection--single {
        height: var(--control-height) !important;
        border-color: var(--border-color) !important;
        border-radius: 0.375rem !important;
        display: flex !important;
        align-items: center !important;
        font-size: 0.875rem !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    .modal-body .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: calc(var(--control-height) - 2px) !important;
        color: #212529 !important;
        padding-left: 0.75rem !important;
        padding-right: 1.75rem !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        width: 100% !important;
    }

    /* Tabla Fija */
    .table-fixed {
        table-layout: fixed !important;
        width: 100% !important;
    }
</style>

<script>
    /**
     * Llena el select de ubicaciones haciendo fetch al endpoint existente de listar
     * @param {number} proveedorId - ID del proveedor seleccionado
     */
    function cargarSelectUbicaciones(proveedorId) {
        const selectUbicacion = document.getElementById('ubicacion_proveedor_id');

        selectUbicacion.innerHTML = '<option value="">Cargando ubicaciones...</option>';

        if (!proveedorId || proveedorId <= 0) {
            selectUbicacion.innerHTML = '<option value="">Seleccione un proveedor primero...</option>';
            return;
        }

        fetch(`/cfsistem/app/controllers/proveedoresController.php?action=listarDireccionesProveedor&proveedor_id=${proveedorId}`)
            .then(res => res.json())
            .then(data => {
                selectUbicacion.innerHTML = '<option value="0">Seleccionar ubicación...</option>';

                if (data.success && data.data.length > 0) {
                    data.data.forEach(u => {
                        let detalleTelefono = u.telefono ? ` (Tel: ${u.telefono})` : '';
                        let option = document.createElement('option');
                        option.value = u.id;
                        option.textContent = `${u.nombre} - ${u.direccion_completa}${detalleTelefono}`;
                        selectUbicacion.appendChild(option);
                    });
                } else {
                    selectUbicacion.innerHTML = '<option value="0"></option>';
                }

                if (window.jQuery && $(selectUbicacion).data('select2')) {
                    $(selectUbicacion).trigger('change');
                }
            })
            .catch(err => {
                console.error("Error al cargar ubicaciones para el select:", err);
                selectUbicacion.innerHTML = '<option value="">Error al cargar ubicaciones</option>';
            });
    }

    function abrirGestionUbicacionesActual() {
        const proveedorId = document.getElementById('proveedor_id').value;
        const selectProveedor = document.getElementById('proveedor_id');
        const nombreProveedor = selectProveedor.options[selectProveedor.selectedIndex]?.text || 'Proveedor';

        if (!proveedorId) {
            Swal.fire('Atención', 'Primero debe seleccionar un proveedor', 'warning');
            return;
        }

        abrirModalGestionUbicaciones(proveedorId, nombreProveedor);
    }

    $(document).ready(function () {
        $('#proveedor_id').on('change', function () {
            const proveedorId = $(this).val();

            if (proveedorId) {
                cargarSelectUbicaciones(proveedorId);
            }
        });
    });

    const URL_CONTROLADOR = '/cfsistem/app/controllers/solicitudesCompraController.php';

    // =====================================================
    // SELECT2 (todos EXCEPTO proveedor_id)
    // =====================================================
    $('.select2-modal:not(#proveedor_id)').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#modalSolicitud')
    });

    // =====================================================
    // 🔥 FIX: SELECT2 PERSONALIZADO — PROVEEDOR
    // El texto del option ya incluye "nombre | razón",
    // así que Select2 busca por ambos SIN matcher custom.
    // El template corta el texto para no duplicar la razón.
    // =====================================================
    $('#proveedor_id').select2({
        width: '100%',
        placeholder: 'Seleccionar proveedor...',
        dropdownParent: $('#modalSolicitud'),

        templateResult: function (state) {
            if (!state.id) return state.text;

            const razon = $(state.element).data('razon') || '';
            const nombre = state.text.split(' | ')[0];

            return $(`
                <div style="line-height:1.15; padding:2px 0;">
                    <div style="font-weight:600; color:#052a52; font-size:0.9rem;">
                        ${nombre}
                    </div>
                    ${razon ? `
                        <div style="font-size:0.72rem; color:#5a7090; margin-top:2px;">
                            ${razon}
                        </div>
                    ` : ''}
                </div>
            `);
        },

        templateSelection: function (state) {
            if (!state.id) return state.text;
            return state.text.split(' | ')[0];
        }
    });

    // =====================================================
    // CALCULAR TOTAL
    // =====================================================
    let recalculandoFila = false;
    let totaLCompra;

    function calcularTotalSol(input) {
        if (recalculandoFila) return;
        recalculandoFila = true;

        try {
            const fila = input.closest('tr');

            const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
            const precioUnitario = parseFloat(fila.querySelector('.precio-unitario').value) || 0;

            const precioTotal = cantidad * precioUnitario;
            fila.querySelector('.precio-total').value = precioTotal.toFixed(2);

            totaLCompra = 0;
            document.querySelectorAll('.precio-total').forEach(el => {
                totaLCompra += parseFloat(el.value) || 0;
            });

            const cT = document.getElementById('costoTotalCompra');
            cT.textContent = totaLCompra.toLocaleString('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
        } finally {
            recalculandoFila = false;
        }
    }

    // =====================================================
    // AGREGAR PRODUCTO
    // =====================================================
    async function recargarProductos() {
        try {
            const resp = await fetch(
                `/cfsistem/app/controllers/egresosController.php?action=obtenerProductosSelect`
            );

            const res = await resp.json();

            if (!res.success) throw new Error(res.message);

            const select = document.getElementById('buscadorProductos');

            select.innerHTML = `<option value="">Escribe para buscar...</option>`;

            res.data.forEach(pr => {
                const option = document.createElement('option');
                option.value = pr.producto_id;
                option.dataset.nombre = pr.nombre;
                option.dataset.sku = pr.sku;
                option.dataset.um = pr.unidad_medida;
                option.dataset.ur = pr.unidad_reporte;
                option.dataset.factor = pr.factor_conversion || 1;
                option.textContent = `[${pr.sku}] ${pr.nombre}`;
                select.appendChild(option);
            });

        } catch (e) {
            console.error(e);
            Swal.fire('Error', 'No se pudo actualizar la lista de productos', 'error');
        }
        $('#buscadorProductos').trigger('change.select2');
    }

    /**
  * Maneja la selección de un producto en Select2 para agregarlo a la tabla de detalle.
  * Si el producto ya existe en la tabla, muestra un aviso y limpia la selección.
  * Al agregar una nueva fila, oculta el estado vacío y desplaza el scroll hasta el final.
  */
    $('#buscadorProductos').on('select2:select', function (e) {
        // Obtener data-* del <option> seleccionado y el ID del producto
        const d = e.params.data.element.dataset;
        const id = $(this).val();

        // Evitar filas duplicadas para el mismo producto
        if ($(`#fila-${id}`).length) {
            Swal.fire('Aviso', 'El producto ya está en la lista', 'info');
            $(this).val(null).trigger('change'); // Limpiar selección en Select2
            return;
        }

        // Ocultar mensaje de lista vacía al tener al menos un producto
        $('#emptyState').addClass('d-none');

        // Insertar nueva fila en el cuerpo de la tabla con cantidad, unidad y precios
        $('#tablaDetalle tbody').append(`
        <tr id="fila-${id}">
            <td class="ps-4">
                <b>${d.nombre}</b><br>
                <small class="text-body-secondary">${d.sku}</small>
            </td>
            <td>
                <input 
                    type="number"
                    name="items[${id}][cant]"
                    class="form-control cantidad"
                    step="0.000001"
                    value="1"
                    min="0.000001"
                    required
                    oninput="calcularTotalSol(this)"
                >
            </td>
            <td>
                <select 
                    name="items[${id}][unidad]" 
                    class="form-select unidad-select"
                    onchange="calcularTotalSol(this)"
                >
                    <option value="1">
                        (${d.ur})
                    </option>
                </select>
            </td>
            <!-- PRECIO UNITARIO: al pulsar Enter reabre el buscador de productos -->
            <td>
                <input 
                    type="number"
                    lang="en-US"
                    name="items[${id}][precioUnitario]"
                    class="form-control precio-unitario"
                    step="0.0001"
                    min="0"
                    placeholder="0.00"
                    required
                    onkeydown="if(event.key==='Enter'){ event.preventDefault(); $('#buscadorProductos').select2('open'); }"
                    oninput="calcularTotalSol(this, 'unitario')"
                >
            </td>
            <!-- PRECIO TOTAL: recalcula el unitario y permite regresar al buscador con Enter -->
            <td style="min-width:160px;">
                <input 
                    type="number"
                    lang="en-US"
                    name="items[${id}][precio]"
                    class="form-control precio-total fw-bold text-success"
                    step="0.01"
                    min="0"
                    placeholder="0.00"
                    onkeydown="if(event.key==='Enter'){ event.preventDefault(); $('#buscadorProductos').select2('open'); }"
                    oninput="calcularTotalSol(this, 'total')"
                    style="font-size:1.1rem;height:45px;min-width:140px;"
                >
            </td>
            <td>
                <button 
                    type="button"
                    class="btn btn-link text-danger"
                    onclick="quitarFilaModal(${id})"
                >
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `);

        // Localizar el contenedor scrollable de la tabla y bajar hasta la última fila
        const $contenedor = $('#tablaDetalle').closest('.tabla-scroll-detalle, .table-responsive');
        if ($contenedor.length) {
            // requestAnimationFrame asegura que el DOM ya renderizó la nueva fila
            requestAnimationFrame(() => {
                $contenedor.scrollTop($contenedor[0].scrollHeight);
            });
        }

        // Resetear el valor de Select2 para dejarlo listo para la siguiente búsqueda
        $(this).val(null).trigger('change');
    });// =====================================================
    // GUARDAR SOLICITUD
    // =====================================================
    $('#formSolicitud').on('submit', async function (e) {
        e.preventDefault();

        if (!$('#tablaDetalle tbody tr').length) {
            Swal.fire('Error', 'Agregue productos', 'warning');
            return;
        }

        Swal.fire({
            title: 'Guardando...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const resp = await fetch(
                `${URL_CONTROLADOR}?action=guardar`, {
                method: 'POST',
                body: new FormData(this)
            }
            );

            const res = await resp.json();

            if (res.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: res.message,
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: 'IMPRIMIR',
                    denyButtonText: 'SALIR',
                    cancelButtonText: 'Cerrar',
                    confirmButtonColor: '#34c759',
                    denyButtonColor: '#5856d6',
                    customClass: {
                        popup: 'rounded-4 border-0 shadow-lg'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#modalSolicitud').modal('hide');
                        prepararImpresion(res.id);

                        setTimeout(() => {
                            ejecutarImpresion();
                            cargarSolicitudes();
                        }, 500);
                    } else if (result.isDenied) {
                        const url = `/cfsistem/app/controllers/solicitudesCompraController.php`;
                        window.open(url, '_blank');
                        setTimeout(() => {
                            window.location.reload();
                        }, 300);
                    } else {
                        setTimeout(() => {
                            window.location.reload();
                        }, 300);
                    }
                });
            } else {
                Swal.fire('Error', res.message, 'error');
            }

        } catch (e) {
            Swal.fire('Error', 'Fallo de conexión', 'error');
        }
    });

    // =====================================================
    // CONVERTIR A COMPRA
    // =====================================================
    $('#formConvertirCompra').on('submit', async function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Procesando ingreso...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const resp = await fetch(
                `${URL_CONTROLADOR}?action=convertirACompra`, {
                method: 'POST',
                body: new FormData(this)
            }
            );

            const res = await resp.json();

            if (res.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: 'Ingresado',
                    text: res.message
                });

                location.reload();
            } else {
                Swal.fire('Error', res.message, 'error');
            }

        } catch (e) {
            Swal.fire('Error', 'Fallo de conexión', 'error');
        }
    });

    // =====================================================
    // ELIMINAR FILA
    // =====================================================
    function quitarFilaModal(id) {
        console.log(id);
        $(`#fila-${id}`).remove();

        if (!$('#tablaDetalle tbody tr').length) {
            $('#emptyState').removeClass('d-none');
        }
    }
    /**
     * Limpia por completo el formulario de solicitud y sus Select2.
     * Se usa al abrir el modal y al cerrarlo, para que NUNCA quede un
     * proveedor/ubicación/producto seleccionado de la vez anterior.
     */
    function resetFormSolicitud() {
        const form = document.getElementById('formSolicitud');
        if (!form) return;

        // 1) Reset nativo (regresa <select> e <input> a su valor por defecto)
        form.reset();

        // 2) Reset explícito de Select2 (el reset nativo NO limpia Select2)
        //    Proveedor
        if (window.jQuery && $('#proveedor_id').data('select2')) {
            $('#proveedor_id').val(null).trigger('change');
        } else {
            $('#proveedor_id').val('');
        }

        // 3) Ubicación: se vacían las opciones y se deja el placeholder original
        const selUbic = document.getElementById('ubicacion_proveedor_id');
        if (selUbic) {
            selUbic.innerHTML = '<option value="">Seleccione un proveedor primero...</option>';
            if (window.jQuery && $(selUbic).data('select2')) {
                $(selUbic).val(null).trigger('change.select2');
            }
        }

        // 4) Buscador de productos
        if (window.jQuery && $('#buscadorProductos').data('select2')) {
            $('#buscadorProductos').val(null).trigger('change.select2');
        } else {
            $('#buscadorProductos').val('');
        }

        // 5) Limpiar tabla, estado vacío y total
        $('#tablaDetalle tbody').empty();
        $('#emptyState').removeClass('d-none');
        $('#costoTotalCompra').text('$0.00');

        // 6) Reiniciar acumuladores globales por si quedaron sucios
        totaLCompra = 0;
        recalculandoFila = false;
    }
    // =====================================================
    // NUEVA SOLICITUD
    // =====================================================
    function nuevaSolicitud() {
        resetFormSolicitud();
        $('#formSolicitud')[0].reset();
        $('#tablaDetalle tbody').empty();
        $('#emptyState').removeClass('d-none');

        $('#modalSolicitud').modal('show');

        function prepararImpresion(id) {
            fetch(`/cfsistem/app/controllers/solicitudesCompraController.php?action=obtenerDetalle&id=${id}`)
                .then(async (res) => {
                    const text = await res.text(); // 👈 primero ver crudo

                    console.log('RAW TEXT RESPONSE:', text);

                    try {
                        return JSON.parse(text); // 👈 intento manual
                    } catch (e) {
                        console.error('ERROR JSON:', e);
                        throw new Error('Respuesta no es JSON válido');
                    }
                })
                .then(res => {

                    console.log('RAW RESPONSE OBJ:', res);
                    console.log('STATUS:', res.status);
                    console.log('DATA:', res.data);
                    console.log('COSTO:', res.costo);

                    if (res.status !== 'success') return;

                    const data = res.data;
                    const infoBase = data[0];
                    const costo = res.costo;


                    console.log(infoBase);
                    if (infoBase.ubicacion_destino > 0) {
                        cargarUbicacionParaEditar(infoBase.ubicacion_destino);

                    }



                    $('#print-folio').text(` #${id.toString().padStart(5, '0')}`);
                    $('#print-fecha').text(`Fecha: ${new Date().toLocaleDateString()}`);
                    $('#print-almacen').text(infoBase.almacen_nombre);
                    $('#print-proveedor').text(infoBase.proveedor_nombre || 'No especificado');
                    $('#print-direccion').text(infoBase.dp_direccion || 'No especificado');
                    $('#print-rfc').text(infoBase.dp_rfc || 'No especificado');
                    $('#print-telefono').text(infoBase.dp_telefono || 'No especificado');
                    $('#print-direccion-recoleccion').text(infoBase.ubicacion_destino || 'No especificado');
                    $('#dp_correo').val(infoBase.dp_correo);

                    $('#costo_total').text(costo.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) || 'nohay costo');

                    let html = '';

                    data.forEach(i => {

                        const factor = parseFloat(i.factor_conversion) || 1;
                        const uBase = i.unidad_medida || 'pzas';
                        const uRep = i.unidad_reporte || 'Mayoreo';
                        const costo = parseFloat(i.costo) || 0;

                        const cantidad = parseFloat(i.cantidad) || 0;

                        const costoUnitario = cantidad > 0 ? (costo / cantidad) : 0;

                        html += `
                <tr>
                    <td class="fw-bold">${i.producto_nombre}</td>

                    <td class="text-center">
                        ${cantidad} ${uRep}
                    </td>

                    <td class="text-center">
                        ${costoUnitario.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                    </td>

                    <td class="text-center">
                        ${costo.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}
                    </td>
                </tr>`;
                    });

                    $('#print-tabla-cuerpo').html(html);

                    new bootstrap.Modal(document.getElementById('modalImprimirSolicitud')).show();
                })
                .catch(err => {
                    console.error('FETCH ERROR:', err);
                });
        }
        recargarProductos();
    }

</script>
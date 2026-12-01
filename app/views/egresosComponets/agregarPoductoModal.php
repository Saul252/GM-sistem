<!-- =========================================================
MODAL NUEVO PRODUCTO (exclusivo para Cotizaciones)
Todos los IDs llevan prefijo "mpc" para no chocar con otros modales.
========================================================= -->
<style>
    /* Por encima de modalCotizacion (1055) */
    #mpcModal {
        z-index: 1075 !important;
    }

    .swal2-container {
        z-index: 20000 !important;
    }

    #mpcModal .mpc-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 1rem;
    }

    #mpcModal .mpc-title {
        font-size: .8rem;
        letter-spacing: .05em;
        text-transform: uppercase;
        font-weight: 700;
    }

    /* Scroll interno: el form debe comportarse como contenedor flex */
    #mpcModal .modal-dialog {
        max-height: calc(100vh - 2rem);
    }

    #mpcModal .modal-content {
        max-height: calc(100vh - 2rem);
        overflow: hidden;
    }

    #mpcModal #mpcForm {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        /* clave para que el body pueda encogerse */
        overflow: hidden;
    }

    #mpcModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        /* aquí aparece el scroll */
    }

    #mpcModal .modal-header,
    #mpcModal .modal-footer {
        flex-shrink: 0;
        /* header y footer siempre visibles */
    }
</style>

<div class="modal fade" id="mpcModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle-fill me-2"></i> Nuevo Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="mpcForm" autocomplete="off">
                <div class="modal-body p-4">

                    <input type="hidden" name="precio_adquisicion" value="0">

                    <!-- INFORMACIÓN -->
                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-box-seam me-2"></i>Información</div>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small text-body-secondary">Nombre del producto</label>
                                <input type="text" name="nombre" id="mpcNombre" class="form-control mpc-upper" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">SKU / Código</label>
                                <input type="text" name="sku" id="mpcSku" class="form-control mpc-upper" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-body-secondary">Categoría</label>
                                <div class="input-group">
                                    <select name="categoria_id" id="mpcCategoria" class="form-select" required>
                                        <option value="">Seleccionar categoría...</option>
                                    </select>
                                    <button type="button" class="btn btn-outline-secondary" id="mpcBtnToggleCat"
                                        title="Agregar categoría">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>

                                <!-- Alta rápida de categoría (inline, sin otro modal) -->
                                <div class="input-group mt-2 d-none" id="mpcCatRapida">
                                    <input type="text" id="mpcCatNombre" class="form-control mpc-upper"
                                        placeholder="Nombre de la nueva categoría">
                                    <button type="button" class="btn btn-success" id="mpcBtnGuardarCat">
                                        <i class="bi bi-save me-1"></i> Guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- UNIDADES -->
                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-diagram-3 me-2"></i>Unidades y conversión</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Unidad mayor (venta)</label>
                                <select name="unidad_reporte" id="mpcUMayor" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Unidad base (venta)</label>
                                <select name="unidad_medida" id="mpcUBase" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Factor de conversión</label>
                                <input type="number" name="factor_conversion" id="mpcFactor" class="form-control"
                                    value="1" step="0.001" min="0.001">
                                <small id="mpcHelper" class="text-primary"></small>
                            </div>
                        </div>
                    </div>

                    <!-- FISCALES -->
                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-receipt me-2"></i>Datos fiscales</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">IVA (%)</label>
                                <input type="number" name="impuesto_iva" class="form-control" value="16">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Clave SAT</label>
                                <input type="text" name="fiscal_clave_prod" class="form-control mpc-upper">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Clave unidad</label>
                                <input type="text" name="fiscal_clave_unidad" class="form-control mpc-upper">
                            </div>
                        </div>
                    </div>

                    <!-- PRECIOS -->
                    <div class="mpc-card p-3">
                        <div class="mpc-title mb-3"><i class="bi bi-cash-coin me-2"></i>Precios de venta</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Minorista</label>
                                <input type="number" step="0.01" min="0" name="precio_minorista" class="form-control"
                                    placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Mayorista</label>
                                <input type="number" step="0.01" min="0" name="precio_mayorista" class="form-control"
                                    placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Distribuidor</label>
                                <input type="number" step="0.01" min="0" name="precio_distribuidor" class="form-control"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="mpcBtnGuardar" class="btn btn-dark rounded-pill px-4">
                        <i class="bi bi-save me-2"></i> Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';

        const URL_PROD = '/cfsistem/app/controllers/productosController.php';
        const URL_CAT = '/cfsistem/app/controllers/egresosController.php?action=guardarCategoria';
        const BTN_HTML = '<i class="bi bi-save me-2"></i> Guardar producto';

        const $ = (id) => document.getElementById(id);
        const modalEl = $('mpcModal');
        const form = $('mpcForm');

        // Mover al <body>: evita quedar atrapado dentro de modalCotizacion
        document.body.appendChild(modalEl);

        /* ---------- Mayúsculas (solo dentro de este modal) ---------- */
        modalEl.querySelectorAll('.mpc-upper').forEach(el => {
            el.addEventListener('input', () => { el.value = el.value.toUpperCase(); });
        });

        /* ---------- SKU automático ---------- */
        function generarSKU(nombre) {
            if (!nombre) return '';
            const limpio = nombre.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase().trim();
            const palabras = limpio.split(/\s+/).filter(Boolean);
            if (!palabras.length) return '';
            const prefijo = palabras[0].substring(0, 2);
            const num = (limpio.match(/\d+/) || [1])[0];
            const rnd = Math.floor(Math.random() * 10000);
            return `${prefijo}-${num}-${rnd}`;
        }
        $('mpcNombre').addEventListener('input', function () {
            $('mpcSku').value = generarSKU(this.value);
        });

        /* ---------- Texto de conversión ---------- */
        function actualizarHelper() {
            const m = $('mpcUMayor').value || 'Unidad';
            const b = $('mpcUBase').value || 'PZA';
            const f = $('mpcFactor').value || '1';
            $('mpcHelper').textContent = `1 ${m} = ${f} ${b}(s)`;
        }
        ['mpcUMayor', 'mpcUBase'].forEach(id => $(id).addEventListener('change', actualizarHelper));
        $('mpcFactor').addEventListener('input', actualizarHelper);

        /* ---------- Cargar categorías ---------- */
        async function cargarCategorias(seleccionarId) {
            const sel = $('mpcCategoria');
            sel.innerHTML = '<option value="">Cargando...</option>';
            const almacenId = document.getElementById('almacen_id')?.value || '';
            try {
                const r = await fetch(`${URL_PROD}?action=getCategoriasJSON&idAlmacen=${encodeURIComponent(almacenId)}`);
                const data = await r.json();
                sel.innerHTML = '<option value="">Seleccionar categoría...</option>';
                (Array.isArray(data) ? data : []).forEach(c => sel.add(new Option(c.nombre, c.id)));
                if (seleccionarId) sel.value = String(seleccionarId);
            } catch (e) {
                console.error(e);
                sel.innerHTML = '<option value="">Error al cargar</option>';
            }
        }

        /* ---------- Cargar unidades ---------- */
        async function cargarUnidades() {
            const may = $('mpcUMayor'), base = $('mpcUBase');
            may.innerHTML = base.innerHTML = '<option value="">Cargando...</option>';
            try {
                const r = await fetch(`${URL_PROD}?action=getUnidadesMedidaJSON`);
                const data = await r.json();
                may.innerHTML = base.innerHTML = '<option value="">Seleccione...</option>';
                (Array.isArray(data) ? data : []).forEach(u => {
                    const txt = `${u.nombre} - ${u.clave}`;
                    may.add(new Option(txt, u.clave));
                    base.add(new Option(txt, u.clave));
                });
            } catch (e) {
                console.error(e);
                may.innerHTML = base.innerHTML = '<option value="">Error al cargar</option>';
            }
        }

        /* ---------- Alta rápida de categoría (inline) ---------- */
        $('mpcBtnToggleCat').addEventListener('click', () => {
            $('mpcCatRapida').classList.toggle('d-none');
            $('mpcCatNombre').focus();
        });

        $('mpcBtnGuardarCat').addEventListener('click', async () => {
            const nombre = $('mpcCatNombre').value.trim();
            if (!nombre) return Swal.fire('Error', 'Escribe un nombre', 'error');

            const fd = new FormData();
            fd.append('nombre', nombre);
            fd.append('almacen', document.getElementById('almacen_id')?.value || '');

            try {
                const r = await fetch(URL_CAT, { method: 'POST', body: fd });
                const txt = await r.text();
                let data;
                try { data = JSON.parse(txt); } catch (e) {
                    console.error('Respuesta inválida:', txt);
                    return Swal.fire('Error', 'Respuesta inválida del servidor', 'error');
                }
                if (data.status !== 'success') {
                    return Swal.fire('Atención', data.message || 'No se pudo guardar', 'warning');
                }
                const sel = $('mpcCategoria');
                if (![...sel.options].some(o => o.value == data.id)) {
                    sel.add(new Option(data.nombre || nombre, data.id));
                }
                sel.value = String(data.id);
                $('mpcCatNombre').value = '';
                $('mpcCatRapida').classList.add('d-none');
            } catch (e) {
                console.error(e);
                Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
            }
        });

        /* ---------- Guardar producto ---------- */
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = $('mpcBtnGuardar');
            btn.disabled = true;
            btn.textContent = 'Guardando...';

            try {
                const r = await fetch(`${URL_PROD}?action=guardarProducto`, {
                    method: 'POST',
                    body: new FormData(form)
                });
                const res = await r.json();

                if (res.status !== 'success') {
                    return Swal.fire('Error', res.message || 'No se pudo guardar', 'error');
                }

                bootstrap.Modal.getInstance(modalEl).hide();
                form.reset();
                actualizarHelper();

                Swal.fire({ icon: 'success', title: 'Producto guardado', text: res.message, timer: 1500, showConfirmButton: false });

                // Refrescar la lista de productos de la cotización y agregarlo a la tabla
                if (typeof recargarProductos === 'function') {
                    await recargarProductos();
                    const sel = document.getElementById('buscadorProductos');
                    const opt = sel && [...sel.options].find(o => o.value == res.id);
                    if (opt && window.jQuery) {
                        window.jQuery(sel).trigger({
                            type: 'select2:select',
                            params: { data: { id: String(res.id), element: opt } }
                        });
                    }
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = BTN_HTML;
            }
        });

        /* ---------- Apilamiento correcto sobre otro modal ---------- */
        modalEl.addEventListener('show.bs.modal', () => {
            // Desactivar el focus trap del modal de abajo (si no, no se puede escribir)
            const cot = document.getElementById('modalCotizacion');
            const inst = cot && bootstrap.Modal.getInstance(cot);
            try { inst?._focustrap?.deactivate(); } catch (_) { }

            cargarCategorias();
            cargarUnidades();
            actualizarHelper();
        });

        modalEl.addEventListener('shown.bs.modal', () => {
            // El backdrop recién creado queda entre ambos modales
            const bds = document.querySelectorAll('.modal-backdrop');
            const ultimo = bds[bds.length - 1];
            if (ultimo) ultimo.style.zIndex = 1070;
            $('mpcNombre').focus();
        });

        modalEl.addEventListener('hidden.bs.modal', () => {
            $('mpcCatRapida').classList.add('d-none');
            // Reactivar el focus trap y el scroll del modal de abajo
            const cot = document.getElementById('modalCotizacion');
            const inst = cot && bootstrap.Modal.getInstance(cot);
            try { if (cot?.classList.contains('show')) inst?._focustrap?.activate(); } catch (_) { }
            if (document.querySelector('.modal.show')) document.body.classList.add('modal-open');
        });

        /* ---------- API global (la usa el botón "Nuevo") ---------- */
        window.abrirModalProducto = function () {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };
    })();
</script>
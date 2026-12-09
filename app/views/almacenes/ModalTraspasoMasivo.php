<!-- =========================================================
     MODAL TRASPASO MASIVO (independiente del #modalTraspaso)
     ========================================================= -->
<div class="modal fade" id="modalTraspasoMasivo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">
                    <i class="bi bi-boxes me-1"></i> Traspaso Masivo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- Cabecera fija -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">1. Almacén de Origen</label>
                        <select id="tm_origen_id" class="form-select border-primary" required>
                            <option value="">Seleccione donde sale la mercancía...</option>
                            <?php foreach ($almacenes as $alm): ?>
                                <option value="<?= $alm['id'] ?>"><?= htmlspecialchars($alm['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">2. Almacén Destino</label>
                        <select id="tm_destino_id" class="form-select" required>
                            <option value="">¿A dónde va la mercancía?</option>
                            <?php foreach ($todosLosAlmacenes as $alm_dest): ?>
                                <?php if ($almacen_usuario > 0 && $alm_dest['id'] == $almacen_usuario)
                                    continue; ?>
                                <option value="<?= $alm_dest['id'] ?>"><?= htmlspecialchars($alm_dest['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">3. Observaciones</label>
                        <textarea id="tm_observaciones" class="form-control" rows="1"
                            placeholder="Notas del traspaso..."></textarea>
                    </div>
                </div>

                <!-- Buscador de producto -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Agregar producto</label>
                    <select id="tm_buscador_producto" class="form-select" style="width:100%;">
                        <option value="">Primero seleccione un origen...</option>
                    </select>
                </div>

                <!-- Tabla carrito -->
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0" id="tm_tabla_carrito">
                        <thead class="table-light">
                            <tr>
                                <th style="width:28%;">Producto</th>
                                <th style="width:12%;">Stock</th>
                                <th style="width:12%;">Cantidad</th>
                                <th style="width:18%;">Unidad</th>
                                <th style="width:18%;">Lote</th>
                                <th style="width:12%;" class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tm_tbody_carrito"></tbody>
                    </table>
                </div>

                <div id="tm_empty_state" class="text-center text-body-secondary small py-4">
                    <i class="bi bi-box fs-3 d-block mb-1 opacity-50"></i>
                    No hay productos en la lista. Busca uno arriba para agregarlo.
                </div>

            </div>

            <div class="modal-footer d-flex justify-content-between">
                <div class="small text-body-secondary">
                    <i class="bi bi-list-check me-1"></i>
                    <span id="tm_contador_carrito">0 productos</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" id="tm_btn_limpiar">
                        <i class="bi bi-eraser"></i> Limpiar
                    </button>
                    <button type="button" class="btn btn-primary" id="tm_btn_enviar">
                        <i class="bi bi-send"></i> Solicitar Traspasos
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
<script>
    /* =========================================================
       TRASPASO MASIVO — Prefijo tm_ (independiente)
       Endpoint: /cfsistem/app/backend/almacen/procesar_traspaso_masivo.php
       ========================================================= */
    (function () {
        'use strict';

        // Cache por almacén (independiente del cacheProductosPorAlmacen del modal simple)
        const tmCacheProductos = {};
        // Mapa productoId -> { nombre, stock, factor, unidad, medida }
        const tmProductosMeta = {};

        // Tolerancia por decimales al comparar cantidades
        const TM_EPSILON = 0.0001;

        /* ---------- Select2 del buscador ---------- */
        function tmInitSelect2Producto() {
            if (typeof window.jQuery === 'undefined' || !window.jQuery.fn.select2) return;
            const $modal = window.jQuery('#modalTraspasoMasivo');
            const $select = $modal.find('#tm_buscador_producto');
            if (!$select.length) return;

            if ($select.hasClass('select2-hidden-accessible')) $select.select2('destroy');

            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: $modal,
                placeholder: 'Escriba SKU o nombre...',
                allowClear: true,
                language: {
                    noResults: () => 'No hay productos disponibles',
                    searching: () => 'Buscando...'
                }
            });

            // Al seleccionar un producto -> agregarlo al carrito
            $select
                .off('select2:select.tmMasivo')
                .on('select2:select.tmMasivo', function (e) {
                    const id = e.params.data.id;
                    tmAgregarProductoAlCarrito(id);
                    window.jQuery(this).val(null).trigger('change.select2');
                });
        }

        /* ---------- Fetch productos con cache ---------- */
        async function tmCargarProductosDesdeAPI(origenId) {
            if (!origenId) return [];
            if (tmCacheProductos[origenId]) return tmCacheProductos[origenId];

            try {
                const resp = await fetch(`/cfsistem/app/controllers/accesoController.php?action=obtenerProductosAlmacen&id=${origenId}`);
                const texto = await resp.text();
                let res;
                try { res = JSON.parse(texto); }
                catch (e) { console.error('❌ Respuesta no JSON:', texto); return []; }

                if (!res.success || !Array.isArray(res.data)) return [];

                const lista = res.data.map(p => ({
                    ...p,
                    almacen_id: p.almacen_id ?? origenId,
                    stock: Number(p.stock ?? 0),
                    factor_conversion: Number(p.factor_conversion ?? 1)
                }));

                tmCacheProductos[origenId] = lista;
                return lista;
            } catch (err) {
                console.error('❌ Error fetch productos:', err);
                return [];
            }
        }

        /* ---------- Repoblar buscador al cambiar origen ---------- */
        async function tmFiltrarProductosPorOrigen() {
            const origenId = document.getElementById('tm_origen_id').value;
            const selectProd = document.getElementById('tm_buscador_producto');

            selectProd.innerHTML = '<option value="">Seleccione producto...</option>';
            tmProductosMetaClear();

            // Al cambiar el origen, los productos y lotes del carrito ya no son válidos
            tmLimpiarCarrito();

            if (!origenId) {
                selectProd.disabled = true;
                tmInitSelect2Producto();
                return;
            }

            const productos = await tmCargarProductosDesdeAPI(origenId);
            const disponibles = productos.filter(p => p.almacen_id == origenId && p.stock > 0);

            if (disponibles.length) {
                disponibles.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.producto_id ?? p.id;
                    opt.text = `${p.nombre} [ ${p.sku} ]`;
                    opt.dataset.stock = p.stock;
                    opt.dataset.factor = p.factor_conversion || 1;
                    opt.dataset.unidad = p.unidad_reporte || 'Unid.';
                    opt.dataset.medida = p.unidad_medida || 'Unid.';
                    opt.dataset.nombre = p.nombre || '';
                    selectProd.appendChild(opt);

                    tmProductosMeta[opt.value] = {
                        nombre: p.nombre || '',
                        stock: Number(p.stock || 0),
                        factor: Number(p.factor_conversion || 1),
                        unidad: p.unidad_reporte || 'Unid.',
                        medida: p.unidad_medida || 'Unid.'
                    };
                });
                selectProd.disabled = false;
            } else {
                selectProd.innerHTML = '<option value="">No hay productos disponibles</option>';
                selectProd.disabled = true;
            }

            tmInitSelect2Producto();
        }

        function tmProductosMetaClear() {
            Object.keys(tmProductosMeta).forEach(k => delete tmProductosMeta[k]);
        }

        /* ---------- Agregar producto al carrito ---------- */
        function tmAgregarProductoAlCarrito(productoId) {
            if (!productoId) return;
            if (document.querySelector(`#tm_tbody_carrito tr[data-producto-id="${productoId}"]`)) {
                Swal.fire('Aviso', 'El producto ya está en la lista.', 'info');
                return;
            }

            const meta = tmProductosMeta[productoId];
            if (!meta) return;

            // Ocultar empty state
            document.getElementById('tm_empty_state').classList.add('d-none');

            const tr = document.createElement('tr');
            tr.dataset.productoId = productoId;
            tr.dataset.productoNombre = meta.nombre;

            const stockMostrar = meta.factor > 0 ? (meta.stock / meta.factor) : meta.stock;
            const stockUnidad = stockMostrar >= 1 ? meta.unidad : meta.medida;
            const stockValor = stockMostrar >= 1 ? stockMostrar.toFixed(2) : meta.stock;

            tr.innerHTML = `
            <td style="max-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <b>${meta.nombre}</b>
            </td>
            <td>
                <span class="badge bg-light text-dark border">
                    ${stockValor} ${stockUnidad}
                </span>
                <input type="hidden" class="tm-stock-base" value="${meta.stock}">
                <input type="hidden" class="tm-factor" value="${meta.factor}">
            </td>
            <td>
                <input type="number" class="form-control form-control-sm tm-cantidad" step="0.01" min="0.01" value="1">
                <input type="hidden" class="tm-cantidad-base" value="1">
                <div class="invalid-feedback tm-feedback small"></div>
            </td>
            <td>
                <select class="form-select form-select-sm tm-unidad-select">
                    <option value="1" data-equivalencia="1" data-medida="${meta.medida}">${meta.medida}</option>
                    <option value="${meta.factor}" data-equivalencia="${meta.factor}" data-medida="${meta.unidad}">${meta.unidad}</option>
                </select>
            </td>
            <td>
                <select class="form-select form-select-sm tm-lote-select" disabled>
                    <option value="">Cargando lotes...</option>
                </select>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-link text-danger p-0 tm-btn-quitar" title="Quitar">
                    <i class="bi bi-trash fs-5"></i>
                </button>
            </td>
        `;

            document.getElementById('tm_tbody_carrito').appendChild(tr);

            // Eventos de la fila
            tr.querySelector('.tm-btn-quitar').addEventListener('click', () => {
                tr.remove();
                tmActualizarContador();
                if (!document.querySelectorAll('#tm_tbody_carrito tr').length) {
                    document.getElementById('tm_empty_state').classList.remove('d-none');
                }
            });

            tr.querySelector('.tm-cantidad').addEventListener('input', () => tmRecalcularFila(tr));
            tr.querySelector('.tm-unidad-select').addEventListener('change', () => tmRecalcularFila(tr));
            tr.querySelector('.tm-lote-select').addEventListener('change', () => tmRecalcularFila(tr)); // 👈 faltaba

            // Cargar lotes de este producto en este almacén
            tmCargarLotesFila(productoId, document.getElementById('tm_origen_id').value, tr);

            // Inicializar cantidad base
            tmRecalcularFila(tr);
            tmActualizarContador();
        }

        /* ---------- Cargar lotes en la fila (lote obligatorio) ---------- */
        async function tmCargarLotesFila(productoId, almacenId, tr) {
            const select = tr.querySelector('.tm-lote-select');
            if (!select) return;

            try {
                const resp = await fetch(`/cfsistem/app/controllers/entregasController.php?ajax=despachar&prodId=${productoId}&almacen=${almacenId}`);
                const data = await resp.json();

                const lotes = (data && Array.isArray(data.data)) ? data.data : [];

                if (!lotes.length) {
                    select.innerHTML = '<option value="">Sin lotes disponibles</option>';
                    select.disabled = true;
                } else {
                    select.innerHTML = '<option value="">Seleccione un lote...</option>';
                    select.disabled = false;

                    lotes.forEach(lote => {
                        const cant = lote.cantidad_actual / lote.factor_conversion;   // solo para mostrar
                        const option = document.createElement('option');
                        option.value = lote.id;
                        option.dataset.cantidadReal = Number(lote.cantidad_actual) || 0;     // lo que se compara
                        option.textContent = `${lote.codigo_lote} (${cant} ${lote.unidad_reporte})`;
                        select.appendChild(option);
                    });
                }
            } catch (e) {
                console.error('❌ Error cargando lotes:', e);
                select.innerHTML = '<option value="">Error al cargar lotes</option>';
                select.disabled = true;
            }

            tmRecalcularFila(tr);
        }

        /* ---------- Recalcular cantidad base y validar contra el lote ---------- */
        function tmRecalcularFila(tr) {
            const cantInput = tr.querySelector('.tm-cantidad');
            const unidadSel = tr.querySelector('.tm-unidad-select');
            const loteSel = tr.querySelector('.tm-lote-select');
            const baseInput = tr.querySelector('.tm-cantidad-base');

            const cant = parseFloat(cantInput.value) || 0;
            const equiv = parseFloat(unidadSel.selectedOptions[0]?.dataset.equivalencia) || 1;
            const cantidadBase = cant * equiv;                 // cantidad_ingresada * unidad
            baseInput.value = cantidadBase;

            const loteOpt = loteSel.selectedOptions[0];
            const tieneLote = !!(loteOpt && loteOpt.value !== '');
            const limite = tieneLote ? (parseFloat(loteOpt.dataset.cantidadReal) || 0) : 0;

            // Si ya eligió lote, se quita el rojo del select
            if (tieneLote) loteSel.classList.remove('is-invalid');

            // Solo se evalúa el exceso cuando hay lote elegido
            const excede = tieneLote && cantidadBase > limite + TM_EPSILON;

            cantInput.classList.toggle('is-invalid', excede);
            tr.dataset.excede = excede ? '1' : '0';
            tr.dataset.limite = limite;

            const fb = tr.querySelector('.tm-feedback');
            if (fb) fb.textContent = `Excede el lote (máx. ${limite})`;
        }

        /* ---------- Contador ---------- */
        function tmActualizarContador() {
            const n = document.querySelectorAll('#tm_tbody_carrito tr').length;
            document.getElementById('tm_contador_carrito').textContent = `${n} producto${n === 1 ? '' : 's'}`;
        }

        /* ---------- Limpiar carrito ---------- */
        function tmLimpiarCarrito() {
            document.getElementById('tm_tbody_carrito').innerHTML = '';
            document.getElementById('tm_empty_state').classList.remove('d-none');
            tmActualizarContador();
        }

        /* ---------- Enviar traspaso masivo (una sola transacción) ---------- */
        async function tmEnviarTraspasosMasivos() {
            const origenId = document.getElementById('tm_origen_id').value;
            const destinoId = document.getElementById('tm_destino_id').value;
            const observ = document.getElementById('tm_observaciones').value || '';
            const btnEnviar = document.getElementById('tm_btn_enviar');

            if (!origenId) return Swal.fire('Falta origen', 'Seleccione el almacén de origen.', 'warning');
            if (!destinoId) return Swal.fire('Falta destino', 'Seleccione el almacén de destino.', 'warning');
            if (origenId === destinoId) {
                return Swal.fire('Error', 'El destino no puede ser igual al origen.', 'error');
            }

            const filas = Array.from(document.querySelectorAll('#tm_tbody_carrito tr'));
            if (!filas.length) {
                return Swal.fire('Carrito vacío', 'Agregue al menos un producto.', 'warning');
            }

            // Revalidar todas las filas con su estado actual
            filas.forEach(tmRecalcularFila);

            // Lote obligatorio en todas las filas
            const sinLote = filas.filter(tr => !tr.querySelector('.tm-lote-select').value);
            if (sinLote.length) {
                sinLote.forEach(tr => tr.querySelector('.tm-lote-select').classList.add('is-invalid'));
                return Swal.fire(
                    'Falta seleccionar lote',
                    'Estos productos no tienen lote:<br><b>' +
                    sinLote.map(tr => tr.dataset.productoNombre).join('<br>') + '</b>',
                    'warning'
                );
            }

            // Preparar items
            const items = filas.map(tr => ({
                producto_id: tr.dataset.productoId,
                nombre: tr.dataset.productoNombre || tr.dataset.productoId,
                cantidad: parseFloat(tr.querySelector('.tm-cantidad-base').value) || 0,
                lote_id: tr.querySelector('.tm-lote-select').value,
                limite: parseFloat(tr.dataset.limite) || 0
            }));

            // Cantidades inválidas
            const invalidos = items.filter(i => !(i.cantidad > 0));
            if (invalidos.length) {
                return Swal.fire('Error', 'Hay filas con cantidad inválida (0 o vacía).', 'error');
            }

            // Cantidades que exceden el lote
            const excedidos = items.filter(i => i.cantidad > i.limite + TM_EPSILON);
            if (excedidos.length) {
                return Swal.fire(
                    'Cantidad excede el lote',
                    'Estos productos exceden la cantidad del lote seleccionado:<br><b>' +
                    excedidos.map(i => `${i.nombre} (${i.cantidad} > ${i.limite})`).join('<br>') + '</b>',
                    'error'
                );
            }

            // Solo lo que el backend necesita
            const productos = items.map(i => ({
                producto_id: i.producto_id,
                cantidad: i.cantidad,
                lote_id: i.lote_id
            }));

            const fd = new FormData();
            fd.append('almacen_origen_id', origenId);
            fd.append('almacen_destino_id', destinoId);
            fd.append('observaciones', observ);
            fd.append('productos', JSON.stringify(productos));

            // Evitar doble clic mientras se procesa
            btnEnviar.disabled = true;
            Swal.fire({
                title: 'Procesando traspaso...',
                text: `Enviando ${items.length} producto(s) en una sola transacción`,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const resp = await fetch('/cfsistem/app/backend/almacen/procesar_traspaso_masivo.php', {
                    method: 'POST',
                    body: fd
                });

                const texto = await resp.text();
                let res;
                try {
                    res = JSON.parse(texto);
                } catch (e) {
                    console.error('❌ Respuesta no JSON:', texto);
                    throw new Error('Respuesta inválida del servidor');
                }

                if (res.status === 'success') {
                    if (typeof tmLimpiarCarrito === 'function') {
                        tmLimpiarCarrito();
                    }

                    const modalEl = document.getElementById('modalTraspasoMasivo');
                    const inst = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
                    if (inst) inst.hide();

                    const idTraspaso = res.id_traspaso_id ?? res.id_traspaso ?? res.data?.id_traspaso_id;

                    if (idTraspaso) {
                        await mostrarTicketTraspasoMasivo(idTraspaso, res);
                    } else {
                        await Swal.fire({
                            icon: 'success',
                            title: '✅ Traspaso registrado',
                            html: `<div class="text-start">
                <div class="alert alert-light border py-1 px-2 small mb-2">
                    <i class="bi bi-upc-scan me-1"></i>
                    Folio: <b>${escaparHtmlTicketMasivo(res.codigo_traspaso || '')}</b>
                </div>
                <p class="mb-0">${items.length} producto(s) enviados. Pendiente de recepción en destino.</p>
            </div>`,
                            confirmButtonText: 'Cerrar'
                        });
                    }
                }
                else {
                    // El backend hizo rollback: NO se guardó nada
                    Swal.fire({
                        icon: 'error',
                        title: 'No se realizó el traspaso',
                        html: `<div class="text-start">
                           <p class="mb-2">${res.message || 'Error desconocido'}</p>
                           <small class="text-body-secondary">
                               No se guardó ningún producto. Corrige el problema y vuelve a intentarlo.
                           </small>
                       </div>`,
                        confirmButtonText: 'Entendido'
                    });
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de conexión',
                    text: err.message,
                    confirmButtonText: 'Entendido'
                });
            } finally {
                btnEnviar.disabled = false;
            }
        }

        /* ---------- Wiring ---------- */
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('modalTraspasoMasivo');
            if (!modalEl) return;

            // Al abrir: init Select2 y contador
            modalEl.addEventListener('shown.bs.modal', function () {
                tmInitSelect2Producto();
                tmActualizarContador();
            });

            // Cambio de origen
            const selOrigen = document.getElementById('tm_origen_id');
            if (selOrigen) selOrigen.addEventListener('change', tmFiltrarProductosPorOrigen);

            // Botones
            const btnLimpiar = document.getElementById('tm_btn_limpiar');
            if (btnLimpiar) btnLimpiar.addEventListener('click', tmLimpiarCarrito);

            const btnEnviar = document.getElementById('tm_btn_enviar');
            if (btnEnviar) btnEnviar.addEventListener('click', tmEnviarTraspasosMasivos);
        });

        // Exponer solo lo necesario para el botón que abre el modal (si lo necesitas)
        window.tmInitSelect2Producto = tmInitSelect2Producto;

    })();

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const origen = document.getElementById('tm_origen_id');
        const destino = document.getElementById('tm_destino_id');
        if (!origen || !destino) return;

        // Guardamos las opciones originales (incluye el placeholder)
        const origenOpts = Array.from(origen.options).map(o => ({ value: o.value, text: o.text }));
        const destinoOpts = Array.from(destino.options).map(o => ({ value: o.value, text: o.text }));

        /**
         * Reconstruye un <select> excluyendo una opción concreta.
         * Mantiene el placeholder y re-marca el valor actual.
         */
        function rebuild(select, options, excludeValue, currentValue) {
            select.innerHTML = '';
            options.forEach(opt => {
                // Nunca excluimos el placeholder (value === '')
                if (opt.value === '' || !excludeValue || opt.value !== excludeValue) {
                    const o = document.createElement('option');
                    o.value = opt.value;
                    o.text = opt.text;
                    if (opt.value === currentValue) o.selected = true;
                    select.appendChild(o);
                }
            });
        }

        function sync() {
            const origenVal = origen.value;
            const destinoVal = destino.value;

            // Destino: oculta la opción elegida en Origen
            rebuild(destino, destinoOpts, origenVal, destinoVal);

            // Origen: oculta la opción elegida en Destino
            rebuild(origen, origenOpts, destinoVal, origenVal);
        }

        origen.addEventListener('change', sync);
        destino.addEventListener('change', sync);
    });
    async function mostrarTicketTraspasoMasivo(idTraspasoId, resFallback = {}) {
        const url = `/cfsistem/app/controllers/traspasosController.php?action=obtenerReporteTraspasoMasivo&id_traspaso_id=${encodeURIComponent(idTraspasoId)}`;

        try {
            const resp = await fetch(url);
            const reporte = await resp.json();

            if (!reporte || reporte.status !== 'success' || !Array.isArray(reporte.data) || reporte.data.length === 0) {
                await Swal.fire({
                    icon: 'success',
                    title: '✅ Traspaso registrado',
                    html: `<div class="text-start">
                    <p class="mb-1">Folio: <b>${escaparHtmlTicketMasivo(resFallback.codigo_traspaso || idTraspasoId)}</b></p>
                    <small class="text-body-secondary">No se encontraron detalles adicionales para el ticket.</small>
                </div>`,
                    confirmButtonText: 'Cerrar'
                });
                return;
            }

            const ticketHtml = construirHtmlTicketTraspasoMasivo(reporte);
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

            const resultadoSwal = await Swal.fire({
                title: 'Ticket de Traspaso Masivo',
                html: ticketHtml,
                width: 460,
                background: isDark ? '#1e2229' : '#ffffff',
                color: isDark ? '#f8f9fa' : '#212529',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-printer"></i> Imprimir',
                cancelButtonText: 'Cerrar'
            });

            if (resultadoSwal.isConfirmed) {
                imprimirTicketTraspasoMasivo(ticketHtml);
            }
        } catch (err) {
            console.error('❌ Error al cargar ticket de traspaso masivo:', err);
            await Swal.fire({
                icon: 'success',
                title: '✅ Traspaso registrado',
                text: `Folio: ${resFallback.codigo_traspaso || idTraspasoId}`,
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function construirHtmlTicketTraspasoMasivo(reporte) {
        const items = reporte.data;
        const primer = items[0];
        const codigoTraspaso = reporte.codigo_traspaso || primer.codigo_traspaso || primer.id_traspaso_id;
        const enviadoPor = primer.usuario_envia_nombre || '—';
        const fechaStr = primer.fecha_traspaso || primer.fecha_movimiento || primer.fecha || '';


        const filasHtml = items.map(item =>
            `
        <div class="border-bottom py-2 text-start" style="border-bottom-style: dashed !important; border-color: var(--bs-border-color) !important;">
            <div class="fw-bold" style="font-size: 16px;">${escaparHtmlTicketMasivo(item.nombre_producto)}</div>
            <div class="mt-1" style="font-size: 14px;">
                Mov: <b>#${item.movimiento_id}</b>
                &nbsp;|&nbsp; Lote: <b>${escaparHtmlTicketMasivo(item.nombre_lote)}</b>
                ${item.lote_id ? `<span class="text-body-secondary" style="font-size: 13px;">(ID: ${item.lote_id})</span>` : ''}
            </div>
            <div class="mt-1" style="font-size: 14px;">
                Cant: <b>${item.cantidad}</b> ${escaparHtmlTicketMasivo(item.unidad_medida || '')}
                &nbsp;|&nbsp; Factor: <b>${item.factor}</b>
                &nbsp;|&nbsp; Conv: <b>${(item.cantidad / item.factor) >= 1 ? item.cantidad / item.factor : item.cantidad}</b> ${(item.cantidad / item.factor) >= 1 ? item.unidad_reporte : item.unidad_medida}}
            </div>
            ${item.observaciones ? `<div class="text-body-secondary mt-1" style="font-size: 13px;">Obs: ${escaparHtmlTicketMasivo(item.observaciones)}</div>` : ''}
        </div>
    `).join('');

        return `
        <div class="text-body text-start mx-auto px-2 py-2" style="font-family: 'Courier New', Courier, monospace; font-size: 15px; line-height: 1.4; max-width: 400px; background-color: transparent;">
            <div class="text-center border-bottom pb-2 mb-2" style="border-bottom-style: dashed !important; border-color: var(--bs-border-color) !important;">
               
                 <div class="fw-bold" style="font-size: 15px;">${primer.almacen_origen} ==> ${primer.almacen_destino}</div>
                
                <div class="mt-1" style="font-size: 14px;">Folio: <b>${escaparHtmlTicketMasivo(codigoTraspaso)}</b></div>
                ${fechaStr ? `<div class="text-body-secondary" style="font-size: 13px;">Fecha: ${escaparHtmlTicketMasivo(fechaStr)}</div>` : ''}
                <div class="text-body-secondary" style="font-size: 13px;">Envía: ${escaparHtmlTicketMasivo(enviadoPor)}</div>
            </div>
            <div>${filasHtml}</div>
            <div class="text-center border-top mt-2 pt-2 text-body-secondary" style="border-top-style: dashed !important; border-color: var(--bs-border-color) !important; font-size: 13px;">
                Total de movimientos/lotes: <b class="text-body" style="font-size: 14px;">${reporte.total_registros ?? items.length}</b>
            </div>
        </div>
    `;
    }

    function imprimirTicketTraspasoMasivo(html) {
        const win = window.open('', '_blank', 'width=440,height=650');
        if (!win) return;
        win.document.write(`
        <html>
        <head><title>Ticket Traspaso Masivo</title></head>
        <body onload="window.print(); window.close();">${html}</body>
        </html>
    `);
        win.document.close();
    }

    function escaparHtmlTicketMasivo(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
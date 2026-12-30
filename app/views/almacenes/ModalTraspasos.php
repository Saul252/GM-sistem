<div class="modal fade" id="modalTraspaso" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-arrow-left-right"></i> Nuevo Traspaso</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTraspaso" action="/cfsistem/app/backend/almacen/procesar_traspaso.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">1. Almacén de Origen</label>
                        <select name="almacen_origen_id" id="origen_id" class="form-select border-primary" required
                            onchange="filtrarProductosPorOrigen()">
                            <option value="">Seleccione donde sale la mercancía...</option>
                            <?php foreach ($almacenes as $alm): ?>
                                <option value="<?= $alm['id'] ?>"><?= htmlspecialchars($alm['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">2. Producto a mover</label>
                        <!-- 🔒 Este es el ÚNICO select con Select2 -->
                        <select name="producto_id" id="traspaso_producto" class="form-select" required
                            onchange="actualizarMaximo()">
                            <option value="">Primero seleccione un origen...</option>
                        </select>
                        <div id="info_stock" class="form-text text-primary fw-bold"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Seleccione lote</label>
                        <select name="lote_id" id="lote_id" class="form-select">
                            <option value="">seleccione lote (opcional)...</option>
                        </select>
                        <div id="info_stock" class="form-text text-primary fw-bold"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">3. Almacén Destino</label>
                            <select name="almacen_destino_id" id="destino_id" class="form-select" required>
                                <option value="">¿A dónde va la mercancía?</option>
                                <?php foreach ($todosLosAlmacenes as $alm_dest): ?>
                                    <?php if ($almacen_usuario > 0 && $alm_dest['id'] == $almacen_usuario)
                                        continue; ?>
                                    <option value="<?= $alm_dest['id'] ?>"><?= htmlspecialchars($alm_dest['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class=" row mb-3">
                            <label class="form-label fw-bold">4. Cantidad a Traspasar</label>
                            <div class=" col-md-6 mb-3">
                                <input type="number" id="traspaso_factor_input" class="form-control text-center"
                                    placeholder="0" min="0" step="0.01">
                                <span class="input-group-text" id="label_unidad_reporte"
                                    style="min-width: 80px;">Unid.</span>
                            </div>
                            <div id="bloque_traspaso" class="col-md-6 mb-3">
                                <input type="number" id="traspaso_piezas_input" class="form-control text-center"
                                    placeholder="0" min="0" step=".01">

                                <span class="input-group-text" id="label_unidad_medida"
                                    style="min-width: 80px;">Unid.</span>
                            </div>


                            <input type="hidden" name="cantidad" id="cantidad_traspaso_final" required>

                            <div id="resumen_conversion"
                                class="mt-2 p-2 rounded border border-subtle border-start border-4 border-primary"
                                style="display:none; font-size: 0.9rem;">
                                <strong>Movimiento total:</strong> <span id="txt_total_pzas">0</span> <span
                                    id="unidadF"></span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarTraspaso">Solicitar
                        Movimiento</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalTraspasosGestion" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Gestión de Traspasos entre Almacenes</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 border-subtle p-3 rounded border">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Almacen origen:</label>
                        <select id="admin_filtro_almacen_origen" class="form-select" onchange="cargarTraspasos()">
                            <option value="">Seleccione un almacén origen...</option>
                            <?php foreach ($almacenes as $a): ?>
                                <option value="<?= $a['id'] ?>">
                                    <?= $a['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label fw-bold">Almacen destino:</label>
                        <select id="admin_filtro_almacen" class="form-select" onchange="cargarTraspasos()">
                            <option value="">Seleccione un almacén destino...</option>
                            <?php foreach ($almacenes_destino as $a): ?>
                                <option value="<?= $a['id'] ?>">
                                    <?= $a['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>



                </div>





                <!-- ✅ FIX: Inputs de fecha con valores por defecto = mes actual -->
                <div class="row g-3 mb-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase">
                            <i class="bi bi-calendar3 me-1"></i> Desde
                        </label>
                        <input type="date" id="filtro_fecha_inicio" class="form-control" value="<?= date('Y-m-01') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase">
                            <i class="bi bi-calendar3 me-1"></i> Hasta
                        </label>
                        <input type="date" id="filtro_fecha_fin" class="form-control" value="<?= date('Y-m-t') ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-primary w-100" onclick="cargarTraspasos()">
                            <i class="bi bi-funnel-fill"></i> Filtrar
                        </button>
                    </div>
                </div>

                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-arribos">
                            📥 Arribos (Por Recibir)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-envios">
                            📤 Envíos (En Tránsito)
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-arribos">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Origen</th>
                                        <th>Enviado por</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="contenedor-arribos">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-envios">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Destino</th>
                                        <th>Estado</th>
                                        <th>Accion</th>
                                    </tr>
                                </thead>
                                <tbody id="contenedor-envios">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    /* =========================================================
   1. VARIABLE GLOBAL (se llena desde la API)
   ========================================================= */
    let productosInventario = [];

    /* Cache opcional por almacén para no repetir fetch */
    const cacheProductosPorAlmacen = {};

    /* =========================================================
       2. SELECT2 — SOLO para #traspaso_producto dentro de #modalTraspaso
       ========================================================= */
    function initSelect2ProductoTraspaso() {
        // Protección: jQuery + Select2 disponibles
        if (typeof window.jQuery === 'undefined' || !window.jQuery.fn.select2) return;

        const $modal = window.jQuery('#modalTraspaso');
        const $select = $modal.find('#traspaso_producto'); // 🔒 acotado al modal

        if (!$select.length) return;

        // Si ya estaba inicializado, destruir antes de recrear
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownParent: $modal,        // 🔑 dropdown dentro del modal
            placeholder: 'Seleccione producto...',
            allowClear: true,
            language: {
                noResults: function () { return 'No hay productos disponibles'; },
                searching: function () { return 'Buscando...'; }
            }
        });

        // Propagar eventos de Select2 al onchange nativo (actualizarMaximo)
        $select
            .off('select2:select.select2Traspaso select2:clear.select2Traspaso')
            .on('select2:select.select2Traspaso select2:clear.select2Traspaso', function () {
                actualizarMaximo();
            });
    }

    /* =========================================================
       3. CARGA DE PRODUCTOS DESDE LA API
       ========================================================= */
    async function cargarProductosDesdeAPI(origenId) {
        if (!origenId) return [];

        if (cacheProductosPorAlmacen[origenId]) {
            productosInventario = cacheProductosPorAlmacen[origenId];
            return productosInventario;
        }

        const url = `/cfsistem/app/controllers/accesoController.php?action=obtenerProductosAlmacen&id=${origenId}`;
        console.log("Consultando URL:", url);

        try {
            const resp = await fetch(url);
            const texto = await resp.text();
            console.log("=== RESPUESTA CRUDA ===", texto);

            let res;
            try {
                res = JSON.parse(texto);
            } catch (e) {
                console.error("❌ El servidor no devolvió JSON válido:", texto);
                return [];
            }

            if (!res.success || !Array.isArray(res.data)) {
                console.error("❌ API sin data válida:", res);
                return [];
            }

            productosInventario = res.data.map(p => ({
                ...p,
                almacen_id: p.almacen_id ?? origenId,
                stock: Number(p.stock ?? 0),
                factor_conversion: Number(p.factor_conversion ?? 1),
            }));

            cacheProductosPorAlmacen[origenId] = productosInventario;
            return productosInventario;
        } catch (err) {
            console.error("❌ Error fetch productos:", err);
            return [];
        }
    }

    /* =========================================================
       4. FILTRAR Y PINTAR EL SELECT DE PRODUCTOS (+ reinit Select2)
       ========================================================= */
    async function filtrarProductosPorOrigen() {
        const origenId = document.getElementById('origen_id').value;
        const selectProd = document.getElementById('traspaso_producto');
        const infoStock = document.getElementById('info_stock');

        selectProd.innerHTML = '<option value="">Seleccione producto...</option>';
        if (infoStock) infoStock.innerText = '';

        if (!origenId) {
            selectProd.disabled = true;
            initSelect2ProductoTraspaso(); // refrescar estado vacío
            return;
        }

        await cargarProductosDesdeAPI(origenId);

        const productosDisponibles = productosInventario.filter(
            p => p.almacen_id == origenId && p.stock > 0
        );

        if (productosDisponibles.length > 0) {
            productosDisponibles.forEach(p => {
                const option = document.createElement('option');
                option.value = p.producto_id ?? p.id;
                option.text = `${p.nombre} [ ${p.sku} ]`;
                option.dataset.stock = p.stock;
                option.dataset.factor = p.factor_conversion || 1;
                option.dataset.unidad = p.unidad_reporte || 'Unid.';
                option.dataset.medida = p.unidad_medida || 'Unid.';
                selectProd.appendChild(option);
            });
            selectProd.disabled = false;
        } else {
            selectProd.innerHTML = '<option value="">No hay productos disponibles</option>';
            selectProd.disabled = true;
        }

        // 🔁 Re-inicializar Select2 tras repoblar opciones
        initSelect2ProductoTraspaso();
    }

    /* =========================================================
       5. VARIABLES GLOBALES DE CONVERSIÓN
       ========================================================= */
    let factorTraspasoActual = 1;
    let stockMaximoTraspaso = 0;
    let unidadNombre = 'Unid.';
    let unidadMedida = 'Unid.';

    /* =========================================================
       6. LOTES
       ========================================================= */
    async function lotes(producto_id, almacenId) {
        const select = document.getElementById("lote_id");
        if (!select) return;




        const resp = await fetch(
            `/cfsistem/app/controllers/entregasController.php?ajax=despachar&prodId=${producto_id}&almacen=${almacenId}`
        );
        console.log(resp);

        let data;
        try {
            data = await resp.json();
        } catch (e) {
            console.error("❌ lotes(): respuesta no JSON", e);
            return;
        }

        if (!data.data || !Array.isArray(data.data)) {
            console.warn("lotes(): sin data válida", data);
            return;
        }
        select.innerHTML = '';

        data.data.forEach(lote => {
            const cant = lote.cantidad_actual / lote.factor_conversion;
            const option = document.createElement('option');
            option.value = lote.id;
            option.textContent = `${lote.codigo_lote} (${cant} ${lote.unidad_reporte})`;
            select.appendChild(option);
        });

        console.log("lotes() ->", producto_id, almacenId, data);
    }

    /* =========================================================
       7. ACTUALIZAR MÁXIMO AL CAMBIAR PRODUCTO
       ========================================================= */
    function actualizarMaximo() {
        const selectProd = document.getElementById('traspaso_producto');
        const infoStock = document.getElementById('info_stock');
        const labelUnidad = document.getElementById('label_unidad_reporte');
        const labelmenor = document.getElementById('label_unidad_medida');
        const almacen = document.getElementById('origen_id');

        const selectedOption = selectProd.options[selectProd.selectedIndex];

        if (selectedOption && selectedOption.value !== "") {
            stockMaximoTraspaso = parseFloat(selectedOption.dataset.stock) || 0;
            factorTraspasoActual = parseFloat(selectedOption.dataset.factor) || 1;
            unidadNombre = selectedOption.dataset.unidad || 'Unid.';
            unidadMedida = selectedOption.dataset.medida || 'Unid.';

            const cantidadReal = stockMaximoTraspaso / factorTraspasoActual;

            lotes(selectedOption.value, almacen.value);

            const bloque = document.getElementById('bloque_traspaso');
            if (bloque) {
                bloque.style.display = (unidadMedida === unidadNombre) ? 'none' : 'block';
            }

            if (infoStock) {
                infoStock.innerText = `Stock disponible: ${cantidadReal >= 1
                    ? cantidadReal + ' ' + unidadNombre
                    : stockMaximoTraspaso + ' ' + unidadMedida
                    }`;
            }
            if (labelUnidad) labelUnidad.innerText = unidadNombre;
            if (labelmenor) labelmenor.innerText = unidadMedida;

            document.getElementById('traspaso_factor_input').value = '';
            document.getElementById('traspaso_piezas_input').value = '';
            calcularTotalTraspaso();
        }
    }

    /* =========================================================
       8. CÁLCULO DE TOTAL Y VALIDACIÓN DE STOCK
       ========================================================= */
    function calcularTotalTraspaso() {
        const cantMayor = parseFloat(document.getElementById('traspaso_factor_input').value) || 0;
        const cantSueltas = parseFloat(document.getElementById('traspaso_piezas_input').value) || 0;

        const totalPiezas = (cantMayor * factorTraspasoActual) + cantSueltas;

        document.getElementById('cantidad_traspaso_final').value = totalPiezas;

        const txtTotal = document.getElementById('txt_total_pzas');
        const unidadF = document.getElementById('unidadF');
        const resumen = document.getElementById('resumen_conversion');
        const btn = document.getElementById('btnGuardarTraspaso');

        if (totalPiezas > 0) {
            resumen.style.display = 'block';

            const totalReal = totalPiezas / factorTraspasoActual;

            txtTotal.innerText = totalReal >= 1
                ? totalReal.toFixed(2)
                : totalPiezas.toFixed(2);

            unidadF.innerText = totalReal >= 1 ? unidadNombre : unidadMedida;

            if (totalPiezas > stockMaximoTraspaso) {
                txtTotal.classList.add('text-danger');
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-x-circle"></i> Stock Insuficiente';
            } else {
                txtTotal.classList.remove('text-danger');
                btn.disabled = false;
                btn.innerHTML = 'Solicitar Movimiento';
            }
        } else {
            resumen.style.display = 'none';
            btn.disabled = true;
        }
    }

    /* =========================================================
       9. EVENTOS
       ========================================================= */
    document.getElementById('traspaso_factor_input').addEventListener('input', calcularTotalTraspaso);
    document.getElementById('traspaso_piezas_input').addEventListener('input', calcularTotalTraspaso);

    // Inicializar Select2 al abrir el modal (por si se abre antes de elegir origen)
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('modalTraspaso');
        if (!modalEl) return;

        modalEl.addEventListener('shown.bs.modal', function () {
            initSelect2ProductoTraspaso();
        });

        // Si Select2 se carga async, reintentar al cargar la ventana
        window.addEventListener('load', initSelect2ProductoTraspaso);
    });

    // Envío del formulario
    document.getElementById('formTraspaso').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const destino = document.getElementById('destino_id').value;
        const origen = document.getElementById('origen_id').value;

        if (origen === destino) {
            Swal.fire('Error', 'El destino no puede ser igual al origen', 'error');
            return;
        }

        Swal.fire({
            title: '¿Confirmar envío?',
            text: 'La mercancía se descontará de tu stock actual.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, enviar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/cfsistem/app/backend/almacen/procesar_traspaso.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status !== 'success') {
                            Swal.fire('Error', data.message, 'error');
                            return;
                        }

                        const movimientoId = data.movimiento_id ?? data.id ?? data.data?.movimiento_id;

                        if (movimientoId) {
                            mostrarTicketTraspaso(movimientoId, data.message);
                        } else {
                            Swal.fire('¡Enviado!', data.message, 'success')
                                .then(() => location.reload());
                        }
                    })
                    .catch(err => {
                        console.error("❌ Error al enviar traspaso:", err);
                        Swal.fire('Error', 'No se pudo procesar el traspaso', 'error');
                    });
            }
        });
    });
    function mostrarTicketTraspaso(movimientoId, mensajeFallback = 'Traspaso registrado correctamente') {
        const url = `/cfsistem/app/controllers/traspasosController.php?action=obtenerReporteLotesPorReferencia&movimiento_id=${encodeURIComponent(movimientoId)}`;

        fetch(url)
            .then(res => res.json())
            .then(reporte => {
                if (!reporte || reporte.status !== 'success' || !Array.isArray(reporte.data) || reporte.data.length === 0) {
                    Swal.fire('¡Enviado!', mensajeFallback, 'success')
                        .then(() => location.reload());
                    return;
                }

                const ticketHtml = construirHtmlTicketTraspaso(reporte);

                Swal.fire({
                    title: 'Ticket de Traspaso',
                    html: ticketHtml,
                    width: 400,
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-printer"></i> Imprimir',
                    cancelButtonText: 'Cerrar'
                }).then(res => {
                    if (res.isConfirmed) {
                        imprimirTicketTraspaso(ticketHtml);
                    }
                    location.reload();
                });
            })
            .catch(err => {
                console.error("❌ Error al cargar reporte de traspaso:", err);
                Swal.fire('¡Enviado!', mensajeFallback, 'success')
                    .then(() => location.reload());
            });
    }

    function construirHtmlTicketTraspaso(reporte) {
        const items = reporte.data;
        const primer = items[0];
        const enviadoPor = primer.usuario_envia_nombre || '—';
        const fechaStr = primer.fecha || '';

        const filasHtml = items.map(item => `
        <div class="border-bottom py-2 text-start" style="border-bottom-style: dashed !important; border-color: var(--bs-border-color) !important;">
            <div class="fw-bold" style="font-size: 16px;">${escaparHtmlTicket(item.nombre_producto)}</div>
            <div class="mt-1" style="font-size: 14px;">
                Lote: <b>${escaparHtmlTicket(item.nombre_lote)}</b>
                ${item.lote_id ? `<span class="text-body-secondary" style="font-size: 13px;">(ID: ${item.lote_id})</span>` : ''}
            </div>
            <div class="mt-1" style="font-size: 14px;">
                Cant: <b>${item.cantidad}</b> ${escaparHtmlTicket(item.unidad_medida || '')}
                &nbsp;|&nbsp; Factor: <b>${item.factor}</b>
                &nbsp;|&nbsp; Conv: <b>${(item.cantidad / item.factor) >= 1 ? item.cantidad / item.factor : item.cantidad}</b> ${(item.cantidad / item.factor) >= 1 ? item.unidad_reporte : item.unidad_medida}}
           
                </div>
            ${item.observaciones ? `<div class="text-body-secondary mt-1" style="font-size: 13px;">Obs: ${escaparHtmlTicket(item.observaciones)}</div>` : ''}
        </div>
    `).join('');

        return `
        <div class="text-body text-start mx-auto px-2 py-2" style="font-family: 'Courier New', Courier, monospace; font-size: 15px; line-height: 1.4; max-width: 380px; background-color: transparent;">
            <div class="text-center border-bottom pb-2 mb-2" style="border-bottom-style: dashed !important; border-color: var(--bs-border-color) !important;">
            
                 <div class="fw-bold" style="font-size: 15px;">${primer.almacen_origen} ==> ${primer.almacen_destino}</div>
                
                <div class="mt-1" style="font-size: 14px;">Mov: #${primer.movimiento_id}</div>
                ${fechaStr ? `<div class="text-body-secondary" style="font-size: 13px;">Fecha: ${escaparHtmlTicket(fechaStr)}</div>` : ''}
                <div class="text-body-secondary" style="font-size: 13px;">Envía: ${escaparHtmlTicket(enviadoPor)}</div>
            </div>
            <div>${filasHtml}</div>
            <div class="text-center border-top mt-2 pt-2 text-body-secondary" style="border-top-style: dashed !important; border-color: var(--bs-border-color) !important; font-size: 13px;">
                Total de registros: <b class="text-body" style="font-size: 14px;">${reporte.total_registros ?? items.length}</b>
            </div>
        </div>
    `;
    }
    function imprimirTicketTraspaso(html) {
        const win = window.open('', '_blank', 'width=420,height=600');
        if (!win) return;
        win.document.write(`
        <html>
        <head><title>Ticket de Traspaso</title></head>
        <body onload="window.print(); window.close();">${html}</body>
        </html>
    `);
        win.document.close();
    }

    function escaparHtmlTicket(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
<script>
    function cargarTraspasos() {
        const almacenId = document.getElementById('admin_filtro_almacen')?.value || '';
        const almacenId_origen = document.getElementById('admin_filtro_almacen_origen')?.value || '';
        const contenedorArribos = document.getElementById('contenedor-arribos');
        const contenedorEnvios = document.getElementById('contenedor-envios');

        // Fechas del filtro (si existen en el DOM)
        const fechaInicio = document.getElementById('filtro_fecha_inicio')?.value || '';
        const fechaFin = document.getElementById('filtro_fecha_fin')?.value || '';

        contenedorArribos.innerHTML = '<tr><td colspan="6" class="text-center">Buscando movimientos...</td></tr>';
        contenedorEnvios.innerHTML = '<tr><td colspan="6" class="text-center">Buscando movimientos...</td></tr>';

        const params = new URLSearchParams({
            action: 'resumen',
            almacen_id: almacenId,
            id_almacen_origen: almacenId_origen
        });
        if (fechaInicio) params.append('fecha_inicio', fechaInicio);
        if (fechaFin) params.append('fecha_fin', fechaFin);

        fetch(`/cfsistem/app/controllers/traspasosController.php?${params.toString()}`)
            .then(r => r.json())
            .then(data => {
                console.log(data);

                // --- CONVERSIÓN VISUAL ---
                const formatearCantidad = (cant, factor, unidadReporte, unidadMedida) => {
                    const c = parseFloat(cant) || 0;
                    const f = parseFloat(factor) || 1;
                    const reporte = unidadReporte || 'Unid.';
                    const medida = unidadMedida || 'Unid.';

                    // No alcanza una unidad de reporte: se muestra en la medida
                    if (f <= 1 || c < f) return `<strong>${c}</strong> ${medida}`;

                    const entero = Math.floor(c / f);
                    const resto = Math.round((c - entero * f) * 100) / 100;

                    let texto = `<strong>${entero} ${reporte}</strong>`;
                    if (resto > 0) texto += ` + ${resto} ${medida}`;
                    return texto;
                };

                // --- PARSEAR productos_lista del masivo ---
                const parsearProductosLista = (listaStr) => {
                    if (!listaStr) return [];
                    return listaStr.split('|').map(p => {
                        const [nombre, cantidad, factor, unidadReporte, unidadMedida] = p.split('§');
                        return {
                            nombre: nombre || '',
                            cantidad: parseFloat(cantidad) || 0,
                            factor: parseFloat(factor) || 1,
                            unidadReporte: unidadReporte || 'Unid.',
                            unidadMedida: unidadMedida || 'Unid.'
                        };
                    });
                };

                // --- LISTA DESPLEGABLE DE PRODUCTOS DEL MASIVO ---
                const renderProductosMasivo = (productosLista, idTraspaso, prefijo) => {
                    const productos = parsearProductosLista(productosLista);
                    if (!productos.length) return '';

                    const filas = productos.map(p => `
                        <tr>
                            <td class="text-start small">${p.nombre}</td>
                            <td class="text-end small">${formatearCantidad(p.cantidad, p.factor, p.unidadReporte, p.unidadMedida)}</td>
                        </tr>
                    `).join('');

                    const idCollapse = `prod-${prefijo}-${idTraspaso}`;

                    return `
                        <div class="mt-1">
                            <a class="small text-decoration-none" data-bs-toggle="collapse" href="#${idCollapse}" role="button">
                                <i class="bi bi-chevron-down"></i> Ver ${productos.length} producto(s)
                            </a>
                            <div class="collapse mt-1" id="${idCollapse}">
                                <table class="table table-sm table-borderless mb-0" style="font-size:0.75rem;">
                                    <tbody>${filas}</tbody>
                                </table>
                            </div>
                        </div>
                    `;
                };

                // Ordenar: masivos primero, luego por fecha descendente
                const ordenar = (a, b) => {
                    if (a.tipo !== b.tipo) return a.tipo === 'masivo' ? -1 : 1;
                    return new Date(b.fecha) - new Date(a.fecha);
                };

                // =========================================================
                // 1. ARRIBOS
                // =========================================================
                contenedorArribos.innerHTML = '';

                const arribos = data.arribos || [];
                if (arribos.length === 0) {
                    contenedorArribos.innerHTML = '<tr><td colspan="6" class="text-center text-body-secondary">No hay mercancía pendiente de recibir.</td></tr>';
                } else {
                    arribos.sort(ordenar);

                    arribos.forEach(mov => {
                        if (mov.tipo === 'masivo') {
                            contenedorArribos.innerHTML += `
                                <tr class="table-light">
                                    <td>
                                        <span class="badge bg-primary me-1">MASIVO</span><br>
                                        <small class="text-body-secondary">${mov.fecha}</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold">${mov.codigo_traspaso || ('#' + mov.id_traspaso_id)}</div>
                                        <div class="small text-body-secondary">
                                            ${mov.total_productos} producto(s) — de <b>${mov.origen}</b>
                                        </div>
                                        ${renderProductosMasivo(mov.productos_lista, mov.id_traspaso_id, 'arribo')}
                                    </td>
                                    <td class="text-primary">Varios productos</td>
                                    <td>${mov.origen} -> ${mov.destino}</td>
                                    <td>${mov.enviado_por}</td>
                                    <td>
                                        <button class="btn btn-success btn-sm mb-1 w-100"
                                            onclick="recibirTraspasoMasivo(${mov.id_traspaso_id})">
                                            <i class="bi bi-check2-all"></i> Recibir todo
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm w-100"
                                            onclick="eliminarTraspasoMasivo(${mov.id_traspaso_id})">
                                            <i class="bi bi-trash"></i> Eliminar masivo
                                        </button>
                                    </td>
                                </tr>
                            `;
                        } else {
                            const cantDisplay = formatearCantidad(
                                mov.cantidad,
                                mov.factor_conversion,
                                mov.unidad_reporte,
                                mov.unidad_medida
                            );

                            contenedorArribos.innerHTML += `
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary me-1">INDIVIDUAL</span><br>
                                        <small class="text-body-secondary">${mov.fecha}</small>
                                    </td>
                                    <td>
                                        <small class="fw-bold">${mov.sku || ''}</small><br>
                                        ${mov.producto}
                                    </td>
                                    <td class="text-primary">${cantDisplay}</td>
                                    <td>${mov.origen} -> ${mov.destino}</td>
                                    <td>${mov.enviado_por}</td>
                                    <td>
                                        <button class="btn btn-success btn-sm mb-1 w-100"
                                            onclick="autorizarRecibo(${mov.id})">
                                            <i class="bi bi-check-circle"></i> Recibir
                                        </button>
                                        <button class="btn btn-danger btn-sm w-100"
                                            onclick="eliminarTraspaso(${mov.id})">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </td>
                                </tr>
                            `;
                        }
                    });
                }

                // =========================================================
                // 2. ENVÍOS
                // =========================================================
                contenedorEnvios.innerHTML = '';

                const envios = data.envios || [];
                if (envios.length === 0) {
                    contenedorEnvios.innerHTML = '<tr><td colspan="6" class="text-center text-body-secondary">No se encontraron envíos realizados.</td></tr>';
                } else {
                    envios.sort(ordenar);

                    envios.forEach(mov => {
                        if (mov.tipo === 'masivo') {
                            const badgeClass = mov.estado === 'Completado'
                                ? 'bg-success'
                                : (mov.estado === 'Cancelado' ? 'bg-secondary' : 'bg-warning text-dark');

                            const progreso = `${mov.recibidos || 0}/${mov.total_productos}`;
                            const codigoSeguro = escaparHtmlTicketMasivo(mov.codigo_traspaso || ('#' + mov.id_traspaso_id));

                            contenedorEnvios.innerHTML += `
                                <tr>
                                    <td>
                                        <span class="badge bg-primary me-1">MASIVO</span><br>
                                        <small class="text-body-secondary">${escaparHtmlTicketMasivo(mov.fecha || '')}</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold">${codigoSeguro}</div>
                                        <div class="small text-body-secondary">
                                            ${mov.total_productos} producto(s) — a <b>${escaparHtmlTicketMasivo(mov.destino || '')}</b>
                                        </div>
                                        ${renderProductosMasivo(mov.productos_lista, mov.id_traspaso_id, 'envio')}
                                    </td>
                                    <td>Varios productos</td>
                                    <td>${escaparHtmlTicketMasivo(mov.origen || '')} =>${escaparHtmlTicketMasivo(mov.destino || '')} </td>
                                    <td>
                                        <span class="badge ${badgeClass}">${escaparHtmlTicketMasivo(mov.estado || '')}</span><br>
                                        <small class="text-body-secondary" style="font-size:0.7rem">
                                            <i class="bi bi-box-seam"></i> ${progreso} recibidos
                                        </small>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" onclick="mostrarTicketTraspasoMasivo(${Number(mov.id_traspaso_id)}, {})">
                                            <i class="bi bi-printer"></i> Imprimir
                                        </button>
                                    </td>
                                </tr>
                            `;
                        } else {
                            const cantDisplay = formatearCantidad(
                                mov.cantidad,
                                mov.factor_conversion,
                                mov.unidad_reporte,
                                mov.unidad_medida
                            );
                            const badgeClass = mov.estado === 'Completado'
                                ? 'bg-success'
                                : 'bg-warning text-dark';

                            const movId = Number(mov.movimiento_id ?? mov.id);

                            contenedorEnvios.innerHTML += `
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary me-1">INDIVIDUAL</span><br>
                                        <small class="text-body-secondary">${escaparHtmlTicketMasivo(mov.fecha || '')}</small>
                                    </td>
                                    <td>${escaparHtmlTicketMasivo(mov.producto || '')}</td>
                                    <td>${cantDisplay}</td>
                                    <td>${escaparHtmlTicketMasivo(mov.origen || '')}=>${escaparHtmlTicketMasivo(mov.destino || '')}</td>
                                    <td><span class="badge ${badgeClass}">${escaparHtmlTicketMasivo(mov.estado || '')}</span></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" onclick="mostrarTicketTraspaso(${movId}, '')">
                                            <i class="bi bi-printer"></i> Imprimir
                                        </button>
                                    </td>
                                </tr>
                            `;
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                contenedorArribos.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error al cargar datos.</td></tr>';
                contenedorEnvios.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error al cargar datos.</td></tr>';
            });
    }

    async function eliminarTraspaso(movimientoId) {
        const confirmacion = await Swal.fire({
            title: '¿Eliminar traspaso?',
            text: 'El stock regresará al almacén de origen. Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        });

        if (!confirmacion.isConfirmed) return;

        const fd = new FormData();
        fd.append('movimiento_id', movimientoId);

        try {
            const resp = await fetch('/cfsistem/app/backend/almacen/eliminar_traspaso.php', {
                method: 'POST',
                body: fd
            });

            const data = await resp.json();

            if (data.status === 'success') {
                Swal.fire({
                    title: 'Eliminado',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#198754'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            }
        } catch (err) {
            console.error('Error al eliminar traspaso:', err);
            Swal.fire({
                title: 'Error técnico',
                text: 'No se pudo conectar con el servidor.',
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        }
    }

    async function eliminarTraspasoMasivo(movimientoId) {
        const confirmacion = await Swal.fire({
            title: '¿Eliminar traspaso?',
            text: 'El stock regresará al almacén de origen. Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        });

        if (!confirmacion.isConfirmed) return;

        const fd = new FormData();
        fd.append('id_traspaso_id', movimientoId);

        try {
            const resp = await fetch('/cfsistem/app/backend/almacen/eliminar_traspaso_masivo.php', {
                method: 'POST',
                body: fd
            });

            const data = await resp.json();

            if (data.status === 'success') {
                Swal.fire({
                    title: 'Eliminado',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#198754'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            }
        } catch (err) {
            console.error('Error al eliminar traspaso:', err);
            Swal.fire({
                title: 'Error técnico',
                text: 'No se pudo conectar con el servidor.',
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        }
    }
</script>
<script src="/cfsistem/app/backend/js/aceptar_arribo.js"></script>
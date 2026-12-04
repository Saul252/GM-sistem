<!-- ============================================================= -->
<!-- MODAL CREAR VALE — monto fijo en pesos (sin porcentaje)       -->
<!-- ============================================================= -->
<style>
    #modalCrearVale .modal-content {
        border: 1px solid var(--bs-border-color);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .35);
    }

    #modalCrearVale .modal-header {
        background: linear-gradient(135deg, #198754, #146c43);
        color: #fff;
        border: 0;
        padding: 1rem 1.25rem;
    }

    #modalCrearVale .modal-header .icono {
        width: 2.5rem;
        height: 2.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .18);
        border-radius: .75rem;
        font-size: 1.2rem;
    }

    #modalCrearVale .modal-body {
        padding: 1.25rem;
    }

    #modalCrearVale .form-label {
        font-size: .75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--bs-secondary-color);
        margin-bottom: .35rem;
    }

    #modalCrearVale .form-control,
    #modalCrearVale .input-group-text {
        background-color: var(--bs-tertiary-bg);
        border-color: var(--bs-border-color);
        color: var(--bs-body-color);
    }

    #modalCrearVale .form-control:focus {
        background-color: var(--bs-body-bg);
        border-color: #198754;
        box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .25);
    }

    #modalCrearVale .form-control[readonly] {
        opacity: .9;
    }

    #modalCrearVale .input-group-text.vale-money {
        background-color: var(--bs-success-bg-subtle);
        border-color: var(--bs-success-border-subtle);
        color: var(--bs-success-text-emphasis);
        font-weight: 700;
    }

    #modalCrearVale #vale_monto {
        color: var(--bs-success-text-emphasis);
        font-weight: 700;
        font-size: 1.1rem;
    }

    #modalCrearVale .vale-nota {
        display: flex;
        gap: .6rem;
        align-items: flex-start;
        padding: .7rem .9rem;
        border-radius: .75rem;
        font-size: .82rem;
        background: var(--bs-info-bg-subtle);
        border: 1px solid var(--bs-info-border-subtle);
        color: var(--bs-info-text-emphasis);
    }

    #modalCrearVale .modal-footer {
        border-top: 1px solid var(--bs-border-color);
        background: var(--bs-tertiary-bg);
        padding: .85rem 1.25rem;
    }

    /* Vista previa tipo boleto */
    .vale-preview {
        position: relative;
        height: 100%;
        min-height: 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
        border-radius: .9rem;
        border: 2px dashed var(--bs-success-border-subtle);
        background: var(--bs-success-bg-subtle);
        color: var(--bs-success-text-emphasis);
    }

    .vale-preview::before,
    .vale-preview::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 1.1rem;
        height: 1.1rem;
        border-radius: 50%;
        background: var(--bs-body-bg);
        border: 2px dashed var(--bs-success-border-subtle);
        transform: translateY(-50%);
    }

    .vale-preview::before {
        left: -.65rem;
    }

    .vale-preview::after {
        right: -.65rem;
    }

    .vale-preview .pv-titulo {
        font-size: .65rem;
        letter-spacing: .2em;
        font-weight: 700;
        opacity: .8;
    }

    .vale-preview .pv-monto {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.1;
        margin: .25rem 0;
    }

    .vale-preview .pv-codigo {
        font-family: 'Courier New', monospace;
        font-size: .78rem;
        font-weight: 700;
        word-break: break-all;
        opacity: .85;
    }
</style>

<div class="modal fade" id="modalCrearVale" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2 mb-0">
                    <span class="icono"><i class="bi bi-ticket-perforated"></i></span>
                    <span>
                        Generar vale de descuento
                        <small class="d-block fw-normal opacity-75" style="font-size:.75rem">
                            Listo para imprimir con código de barras y QR
                        </small>
                    </span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <!-- ===== Columna de datos ===== -->
                    <div class="col-md-7">
                        <div class="row g-3">

                            <!-- Monto del vale (fijo, en pesos) -->
                            <div class="col-12">
                                <label class="form-label">Monto del vale</label>
                                <div class="input-group">
                                    <span class="input-group-text vale-money">$</span>
                                    <input type="number" id="vale_monto" class="form-control" step="0.01" min="1"
                                        placeholder="0.00" oninput="montoValeEditado()">
                                </div>
                                <small class="text-body-secondary" id="vale_leyenda">
                                    Ingresa el monto del vale
                                </small>
                            </div>

                            <!-- Código del cupón -->
                            <div class="col-12">
                                <label class="form-label">Código del cupón</label>
                                <div class="input-group">
                                    <input type="text" id="vale_codigo" class="form-control fw-bold text-uppercase"
                                        readonly>
                                    <button class="btn btn-outline-secondary" type="button"
                                        onclick="regenerarCodigoVale()" title="Regenerar">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ===== Vista previa ===== -->
                    <div class="col-md-5">
                        <div class="vale-preview">
                            <div class="pv-titulo">VALE DE DESCUENTO</div>
                            <div class="pv-monto" id="pv_monto">$0.00</div>
                            <div class="pv-codigo" id="pv_codigo">—</div>
                        </div>
                    </div>

                    <!-- Expiración -->
                    <div class="col-md-6">
                        <label class="form-label">Fecha de expiración</label>
                        <input type="datetime-local" id="vale_expiracion" class="form-control">
                    </div>

                    <!-- Observaciones -->
                    <div class="col-md-6">
                        <label class="form-label">Observaciones (opcional)</label>
                        <input type="text" id="vale_obs" class="form-control" maxlength="255"
                            placeholder="Ej. Cupón de bienvenida">
                    </div>

                    <!-- Nota -->
                    <div class="col-12">
                        <div class="vale-nota">
                            <i class="bi bi-info-circle mt-1"></i>
                            <span>El vale se guardará <strong>activo</strong> y quedará listo para imprimir.</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success px-4" id="btnGuardarVale" onclick="guardarImprimirVale()">
                    <i class="bi bi-printer"></i> Guardar e imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Botón que abre el modal -->
<button type="button" class="btn btn-success" onclick="abrirModalCrearVale()">
    <i class="bi bi-ticket-perforated"></i> Crear Vale
</button>

<script>
    // =====================================================
    // MODAL VALE — funciones
    // =====================================================
    const FRASES_VALE = ['unico', 'suerte', 'bono', 'regalo', 'premio', 'gana', 'vale', 'magia'];

    // -------- Código único --------
    function generarCodigoVale() {
        const now = new Date();
        const dd = String(now.getDate()).padStart(2, '0');
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const yy = String(now.getFullYear()).slice(-2);
        const hh = String(now.getHours()).padStart(2, '0');
        const mi = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        const rnd = String(Math.floor(Math.random() * 90) + 10);
        const frase = FRASES_VALE[Math.floor(Math.random() * FRASES_VALE.length)];
        return (frase + dd + mm + yy + hh + mi + ss + rnd).toUpperCase();
    }

    function regenerarCodigoVale() {
        document.getElementById('vale_codigo').value = generarCodigoVale();
        actualizarPreviewVale();
    }

    // -------- Vista previa --------
    function actualizarPreviewVale() {
        const monto = parseFloat(document.getElementById('vale_monto').value) || 0;
        const codigo = document.getElementById('vale_codigo').value || '—';

        document.getElementById('pv_monto').textContent = '$' + monto.toFixed(2);
        document.getElementById('pv_codigo').textContent = codigo;
    }

    // El monto se puede editar a mano; solo refresca la vista previa
    function montoValeEditado() {
        actualizarPreviewVale();
    }

    // -------- Abrir modal --------
    /**
     * Abre el modal para crear vale.
     * @param {number|null} monto        Importe fijo del vale en pesos (ej. 500 → vale de $500).
     * @param {string|null} observacion  Texto descriptivo opcional para el campo de observaciones.
     */
    function abrirModalCrearVale(monto = null, observacion = null) {
        document.getElementById('vale_codigo').value = generarCodigoVale();

        // Observación (si no viene, limpia el campo)
        const obsEl = document.getElementById('vale_obs');
        if (obsEl) obsEl.value = observacion ? String(observacion) : '';

        // Monto fijo del vale
        const montoNum = (monto !== null && monto !== undefined && !isNaN(parseFloat(monto)))
            ? Math.round(parseFloat(monto) * 100) / 100
            : null;

        document.getElementById('vale_monto').value = montoNum !== null && montoNum > 0 ? montoNum.toFixed(2) : '';
        document.getElementById('vale_leyenda').textContent = montoNum !== null && montoNum > 0
            ? 'Monto calculado según las ofertas aplicadas (puedes ajustarlo)'
            : 'Ingresa el monto del vale';

        // Expiración por defecto: 30 días (hora local)
        const f = new Date();
        f.setDate(f.getDate() + 30);
        f.setMinutes(0, 0, 0);
        const local = new Date(f.getTime() - f.getTimezoneOffset() * 60000);
        document.getElementById('vale_expiracion').value = local.toISOString().slice(0, 16);

        actualizarPreviewVale();

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCrearVale')).show();
    }

    // -------- Guardar + imprimir --------
    async function guardarImprimirVale() {
        const monto = parseFloat(document.getElementById('vale_monto').value) || 0;
        const codigo = document.getElementById('vale_codigo').value.trim();
        const expiracion = document.getElementById('vale_expiracion').value;
        const obs = document.getElementById('vale_obs').value.trim();

        if (monto < 1) {
            return Swal.fire('Aviso', 'El monto del vale debe ser al menos $1', 'warning');
        }
        if (!codigo) {
            return Swal.fire('Aviso', 'El código del cupón es obligatorio', 'warning');
        }

        const $btn = $('#btnGuardarVale').prop('disabled', true);
        Swal.fire({
            title: 'Generando vale...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const fd = new FormData();
            fd.append('codigo_cupon', codigo);
            fd.append('cliente_id', $('#cliente_id_editar').val() || '');
            fd.append('monto', monto.toFixed(2));
            fd.append('fecha_expiracion', expiracion ? expiracion.replace('T', ' ') + ':00' : '');
            fd.append('estado', 'activo');
            fd.append('observaciones', obs);

            const resp = await fetch('/cfsistem/app/controllers/valesController.php?action=crearVale', {
                method: 'POST',
                body: fd
            });
            const res = await resp.json();

            if (res.status !== 'success') {
                Swal.close();
                $btn.prop('disabled', false);
                return Swal.fire('Error', res.message || 'No se pudo crear el vale', 'error');
            }

            bootstrap.Modal.getInstance(document.getElementById('modalCrearVale'))?.hide();

            imprimirValeEnIframe({
                codigo: codigo,
                monto: monto,
                emitido: new Date(),
                expira: expiracion ? new Date(expiracion) : null,
                obs: obs
            });

            Swal.fire({
                icon: 'success',
                title: 'Vale creado',
                html: `<p class="mb-1">Código: <b>${codigo}</b></p>
                       <p class="mb-0">Monto: <b>$${monto.toFixed(2)}</b></p>`,
                timer: 2500,
                showConfirmButton: false
            });

        } catch (e) {
            console.error(e);
            Swal.close();
            Swal.fire('Error', 'Fallo de conexión con el servidor', 'error');
        } finally {
            $btn.prop('disabled', false);
        }
    }

    // =====================================================
    // Ticket en iframe oculto (58 mm, siempre B/N)
    // =====================================================
    function imprimirValeEnIframe(datos) {
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => (
            { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
        ));

        const fmtMoney = n => '$' + (parseFloat(n) || 0).toFixed(2);
        const fmtFecha = d => d
            ? d.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: '2-digit' })
            : 'Sin límite';

        const codigo = datos.codigo || '';
        const codigoJS = JSON.stringify(codigo);

        document.getElementById('vale-iframe-print')?.remove();

        const iframe = document.createElement('iframe');
        iframe.id = 'vale-iframe-print';
        iframe.style.cssText =
            'position:fixed; left:-9999px; top:-9999px; width:58mm; height:90mm; border:0; opacity:0; pointer-events:none;';
        document.body.appendChild(iframe);

        const doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Vale</title>
<style>
    @page { size: 58mm auto; margin: 0; }
    * { box-sizing: border-box; }
    html, body {
        margin: 0; padding: 0;
        width: 58mm;
        background: #fff;
        font-family: 'Courier New', monospace;
        color: #000;
        text-align: center;
    }
    body { padding: 2mm 3mm; font-size: 9px; line-height: 1.25; }
    .titulo { font-size: 11px; font-weight: bold; letter-spacing: 1px; }
    .sub { font-size: 8px; }
    .monto { font-size: 20px; font-weight: bold; margin: 1mm 0; }
    .codigo-texto {
        font-size: 9px; font-weight: bold;
        letter-spacing: .5px; word-break: break-all;
        margin: 1mm 0;
    }
    .barcode svg { width: 100%; height: 10mm; display: block; }
    #qr { display: flex; justify-content: center; margin: 1.5mm 0; }
    #qr img, #qr canvas { width: 18mm !important; height: 18mm !important; }
    .separator { border-top: 1px dashed #000; margin: 1.5mm 0; }
    .small { font-size: 7.5px; line-height: 1.3; }
</style>
</head>
<body>
    <div class="titulo">VALE DE DESCUENTO</div>
    <div class="sub">CF Sistemas</div>
    <div class="separator"></div>

    <div class="monto">${esc(fmtMoney(datos.monto))}</div>
    <div class="codigo-texto">${esc(codigo)}</div>

    <div class="barcode"><svg id="barcode"></svg></div>
    <div id="qr"></div>

    <div class="separator"></div>
    <div class="small">
        Emitido: ${esc(fmtFecha(datos.emitido))} · Vence: ${esc(fmtFecha(datos.expira))}<br>
        ${datos.obs ? esc(datos.obs) + '<br>' : ''}
        Presenta este vale en tu próxima compra.
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"><\/script>
    <script>
        window.addEventListener('load', function () {
            try {
                if (typeof JsBarcode !== 'undefined') {
                    JsBarcode('#barcode', ${codigoJS}, {
                        format: 'CODE128',
                        width: 1,
                        height: 35,
                        displayValue: false,
                        margin: 0
                    });
                }
                if (typeof QRCode !== 'undefined') {
                    new QRCode(document.getElementById('qr'), {
                        text: ${codigoJS},
                        width: 70,
                        height: 70,
                        correctLevel: QRCode.CorrectLevel.M
                    });
                }
            } catch (err) {
                console.error('Error generando barcode/QR:', err);
            }
            window.__valeListo = true;
        });
    <\/script>
</body>
</html>`);
        doc.close();

        let intentos = 0;
        const maxIntentos = 40;
        const check = setInterval(() => {
            intentos++;
            const win = iframe.contentWindow;
            if (!win) return;

            if (win.__valeListo === true || intentos >= maxIntentos) {
                clearInterval(check);
                try {
                    win.focus();
                    win.print();
                } catch (e) {
                    console.error('Error al imprimir:', e);
                }
                setTimeout(() => iframe.remove(), 1500);
            }
        }, 100);
    }

    /**
     * Analiza las filas de #tablaDetalleEditar y consulta las ofertas.
     * Por cada producto con oferta, si (cantidad * equivalencia) >= oferta.cantidad:
     *     monto de la línea = (cantidad * equivalencia) / oferta.cantidad * oferta.descuento
     * donde oferta.descuento es un IMPORTE FIJO EN PESOS (ej. $100 por cada 100 piezas).
     * Los montos de todos los productos participantes se SUMAN y ese total
     * es el importe del vale (ej. 5000 piezas, $100 por cada 100 → vale de $500).
     */
    async function evaluarOfertasYAbrirCupon() {
        const filas = $('#tablaDetalleEditar tbody tr');

        if (!filas.length) {
            return Swal.fire('Aviso', 'No hay productos en el detalle para evaluar ofertas.', 'info');
        }

        // 1. Recorrer productos y calcular cantidad * equivalencia
        const itemsDetalle = [];
        filas.each(function () {
            const fila = $(this);
            const rawId = fila.attr('id') || '';
            const productoId = parseInt(rawId.replace('filaEditar-', ''), 10) || 0;

            const cantidadInicial = parseFloat(fila.find('.cantidad-editar').val()) || 0;
            const eqInput = parseFloat(fila.find('.equivalencia').val());
            const eqSelect = parseFloat(fila.find('.unidad-select-editar option:selected').data('equivalencia'));
            const equivalencia = (!isNaN(eqInput) && eqInput > 0)
                ? eqInput
                : ((!isNaN(eqSelect) && eqSelect > 0) ? eqSelect : 1);

            const cantidadEquivalente = cantidadInicial * equivalencia;
            const nombreProducto = fila.find('td').first().text().trim() || `Producto #${productoId}`;

            if (productoId > 0) {
                itemsDetalle.push({
                    producto_id: productoId,
                    nombre: nombreProducto,
                    cantidadInicial,
                    equivalencia,
                    cantidadEquivalente
                });
            }
        });

        if (!itemsDetalle.length) {
            return Swal.fire('Aviso', 'No se detectaron productos válidos en la tabla.', 'warning');
        }

        try {
            // 2. Obtener ofertas registradas
            const resp = await fetch('/cfsistem/app/controllers/ofertasController.php?action=listar');
            const res = await resp.json();
            const ofertas = (res.success && Array.isArray(res.data)) ? res.data : [];

            if (!ofertas.length) {
                return Swal.fire('Sin ofertas', 'No hay ofertas registradas actualmente.', 'info');
            }

            // 3. Línea por línea: calcular el monto en pesos y acumularlo
            const participantes = [];
            let montoTotal = 0;

            itemsDetalle.forEach(item => {
                if (item.cantidadEquivalente <= 0) return;

                // Si un mismo producto tiene varias ofertas, se toma la que dé más monto a esa línea
                let mejor = null;

                ofertas.forEach(oferta => {
                    const ofertaProdId = parseInt(oferta.producto_id, 10) || 0;
                    const cantidadLimite = parseFloat(oferta.cantidad) || 0;
                    const importeBase = parseFloat(oferta.descuento) || 0;   // pesos

                    if (ofertaProdId !== item.producto_id) return;
                    if (cantidadLimite <= 0 || importeBase <= 0) return;
                    if (item.cantidadEquivalente < cantidadLimite) return;

                    const montoLinea = (item.cantidadEquivalente / cantidadLimite) * importeBase;

                    if (!mejor || montoLinea > mejor.montoLinea) {
                        mejor = {
                            oferta_id: oferta.id,
                            cantidadLimite,
                            importeBase,
                            montoLinea
                        };
                    }
                });

                if (mejor) {
                    montoTotal += mejor.montoLinea;
                    participantes.push({ ...item, ...mejor });
                }
            });

            if (!participantes.length) {
                return Swal.fire(
                    'Sin oferta aplicable',
                    'Ningún producto cumple con la cantidad mínima de una oferta.',
                    'info'
                );
            }

            montoTotal = Math.round(montoTotal * 100) / 100;

            // 4. Observación con el detalle de cada producto participante
            const detalleObs = participantes.map(p =>
                `${p.nombre} (Oferta #${p.oferta_id}: ${p.cantidadEquivalente}/${p.cantidadLimite} x $${p.importeBase} = $${p.montoLinea.toFixed(2)})`
            ).join(' + ');

            const observacion = `Vale por ofertas $${montoTotal.toFixed(2)} → ${detalleObs}`;

            // 5. Abrir el modal con el importe fijo del vale
            abrirModalCrearVale(montoTotal, observacion);
        } catch (err) {
            console.error('Error al evaluar ofertas:', err);
            Swal.fire('Error', 'No se pudieron consultar las ofertas para validar el cupón.', 'error');
        }
    }
</script>
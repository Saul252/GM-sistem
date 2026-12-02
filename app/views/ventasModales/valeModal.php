<!-- ============================================================= -->
<!-- MODAL CREAR VALE — con slider de porcentaje (0% – 100%)       -->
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

    /* Slider de porcentaje */
    #modalCrearVale .vale-slider-wrap {
        background: var(--bs-tertiary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: .85rem;
        padding: .85rem 1rem .5rem;
    }

    #modalCrearVale .vale-slider-pct {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--bs-success-text-emphasis);
        line-height: 1;
    }

    #modalCrearVale .vale-slider-pct small {
        font-size: .9rem;
        font-weight: 600;
        opacity: .7;
    }

    #modalCrearVale #vale_pct_slider {
        accent-color: #198754;
        width: 100%;
    }

    #modalCrearVale #vale_pct_slider::-webkit-slider-thumb {
        background: #198754;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #198754;
        width: 1.15rem;
        height: 1.15rem;
        margin-top: -.45rem;
    }

    #modalCrearVale #vale_pct_slider::-webkit-slider-runnable-track {
        height: .35rem;
        border-radius: 1rem;
        background: var(--bs-success-bg-subtle);
    }

    #modalCrearVale .vale-slider-marks {
        display: flex;
        justify-content: space-between;
        font-size: .68rem;
        color: var(--bs-secondary-color);
        margin-top: .15rem;
        font-weight: 600;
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

    .vale-preview .pv-pct {
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .05em;
        opacity: .85;
        margin-bottom: .25rem;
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

                            <!-- Monto de la venta -->
                            <div class="col-12">
                                <label class="form-label">Monto de la venta</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" id="vale_monto_venta" class="form-control" step="0.01" min="0"
                                        placeholder="0.00" oninput="calcularValeModal()">
                                </div>
                            </div>

                            <!-- Slider de porcentaje 0–100% -->
                            <div class="col-12">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Porcentaje del vale</span>
                                    <span class="vale-slider-pct">
                                        <span id="vale_pct_valor">2</span><small>%</small>
                                    </span>
                                </label>

                                <div class="vale-slider-wrap">
                                    <input type="range" id="vale_pct_slider" class="form-range" min="0" max="100"
                                        step="0.5" value="2" oninput="onSliderVale(this.value)">
                                    <div class="vale-slider-marks">
                                        <span>0%</span>
                                        <span>25%</span>
                                        <span>50%</span>
                                        <span>75%</span>
                                        <span>100%</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Monto del vale (calculado, editable) -->
                            <div class="col-12">
                                <label class="form-label">Monto del vale</label>
                                <div class="input-group">
                                    <span class="input-group-text vale-money">$</span>
                                    <input type="number" id="vale_monto" class="form-control" step="0.01" min="1"
                                        oninput="montoValeEditado()">
                                </div>
                                <small class="text-body-secondary" id="vale_regla_leyenda">
                                    $100 por cada $5,000 de compra (2.00%)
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
                            <div class="pv-pct" id="pv_pct">2% de descuento</div>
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
        const pct = parseFloat(document.getElementById('vale_pct_slider').value) || 0;

        document.getElementById('pv_monto').textContent = '$' + monto.toFixed(2);
        document.getElementById('pv_pct').textContent = pct.toFixed(1).replace(/\.0$/, '') + '% de descuento';
        document.getElementById('pv_codigo').textContent = codigo;
    }

    // -------- El slider mueve el % --------
    function onSliderVale(valor) {
        const pct = parseFloat(valor) || 0;
        document.getElementById('vale_pct_valor').textContent = pct.toFixed(1).replace(/\.0$/, '');
        calcularValeModal();
    }

    // -------- Cálculo del vale según el % del slider --------
    function calcularValeModal() {
        const venta = parseFloat(document.getElementById('vale_monto_venta').value) || 0;
        const pct = parseFloat(document.getElementById('vale_pct_slider').value) || 0;

        // Leyenda dinámica
        const leyenda = pct > 0
            ? `${pct.toFixed(1).replace(/\.0$/, '')}% del total de la venta`
            : 'Mueve el deslizador para asignar un porcentaje';
        document.getElementById('vale_regla_leyenda').textContent = leyenda;

        // Monto proporcional
        if (venta > 0 && pct > 0) {
            const vale = venta * (pct / 100);
            document.getElementById('vale_monto').value = vale.toFixed(2);
        } else {
            document.getElementById('vale_monto').value = '';
        }

        actualizarPreviewVale();
    }

    // El monto se puede editar a mano; solo refresca la vista previa
    function montoValeEditado() {
        actualizarPreviewVale();
    }

    // -------- Abrir modal --------
    function abrirModalCrearVale() {
        const textoLimpio = $("#costoTotalCompraEditar").text().replace(/[^0-9.-]+/g, "");
        const montoVenta = parseFloat(textoLimpio) || 0;

        document.getElementById('vale_monto_venta').value = montoVenta > 0 ? montoVenta.toFixed(2) : '';
        document.getElementById('vale_codigo').value = generarCodigoVale();
        document.getElementById('vale_obs').value = '';

        // Expiración por defecto: 30 días (hora local)
        const f = new Date();
        f.setDate(f.getDate() + 30);
        f.setMinutes(0, 0, 0);
        const local = new Date(f.getTime() - f.getTimezoneOffset() * 60000);
        document.getElementById('vale_expiracion').value = local.toISOString().slice(0, 16);

        // Se respeta el % que haya dejado el cajero
        const pctActual = parseFloat(document.getElementById('vale_pct_slider').value) || 2;
        document.getElementById('vale_pct_valor').textContent = pctActual.toFixed(1).replace(/\.0$/, '');
        calcularValeModal();

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCrearVale')).show();
    }

    // -------- Guardar + imprimir --------
    async function guardarImprimirVale() {
        const montoVenta = parseFloat(document.getElementById('vale_monto_venta').value) || 0;
        const monto = parseFloat(document.getElementById('vale_monto').value) || 0;
        const codigo = document.getElementById('vale_codigo').value.trim();
        const expiracion = document.getElementById('vale_expiracion').value;
        const obs = document.getElementById('vale_obs').value.trim();
        const pct = parseFloat(document.getElementById('vale_pct_slider').value) || 0;

        if (montoVenta <= 0) {
            return Swal.fire('Aviso', 'Ingrese el monto de la venta', 'warning');
        }
        if (pct <= 0) {
            return Swal.fire('Aviso', 'Mueva el deslizador para asignar un porcentaje mayor a 0%', 'warning');
        }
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
                pct: pct,
                emitido: new Date(),
                expira: expiracion ? new Date(expiracion) : null,
                obs: obs
            });

            Swal.fire({
                icon: 'success',
                title: 'Vale creado',
                html: `<p class="mb-1">Código: <b>${codigo}</b></p>
                   <p class="mb-1">Monto: <b>$${monto.toFixed(2)}</b></p>
                   <p class="mb-0">Descuento: <b>${pct.toFixed(1).replace(/\.0$/, '')}%</b></p>`,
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
        const fmtPct = n => (parseFloat(n) || 0).toFixed(1).replace(/\.0$/, '') + '%';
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
    .pct { font-size: 12px; font-weight: bold; margin: 1mm 0 0; }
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

    <div class="pct">${esc(fmtPct(datos.pct))} DE DESCUENTO</div>
    <div class="monto">${esc(fmtMoney(datos.monto))}</div>
    <div class="codigo-texto">${esc(codigo)}</div>

    <div class="barcode"><svg id="barcode"></svg></div>
    <div id="qr"></div>

    <div class="separator"></div>
    <div class="small">
        Emitido: ${esc(fmtFecha(datos.emitido))} · Vence: ${esc(fmtFecha(datos.expira))}<br>
        ${datos.obs ? esc(datos.obs) + '<br>' : ''}
        Presenta este vale al pagar.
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
</script>
function abrirModalNuevoCliente() {
    new bootstrap.Modal(document.getElementById('modalNuevoCliente')).show();
}
function obtenerOGenerarRFC() {
    let rfc = $('#rfc').val() ? $('#rfc').val().trim() : '';

    // Si el RFC ya tiene valor, se normaliza a mayúsculas y se devuelve
    if (rfc !== '') {
        return rfc.toUpperCase();
    }

    // 35 caracteres: letras A-Z sin 'X' (25) + números 0-9 (10)
    const pool = "ABCDEFGHIJKLMNOPQRSTUVWYZ0123456789";
    const len = pool.length;

    const ahora = new Date();
    const partesFecha = [
        ahora.getFullYear(),
        ahora.getMonth() + 1,
        ahora.getDate(),
        ahora.getHours(),
        ahora.getMinutes(),
        ahora.getSeconds(),
        ahora.getMilliseconds()
    ];

    // Semilla base combinando timestamp y componentes de fecha/hora
    let semilla = (Date.now() ^ partesFecha.reduce((acc, val, idx) => acc + ((val * (idx + 31)) >>> 0), 0)) >>> 0;

    // Buffer criptográfico si el navegador lo soporta
    const randomBytes = (typeof window !== 'undefined' && window.crypto && window.crypto.getRandomValues)
        ? window.crypto.getRandomValues(new Uint32Array(12))
        : null;

    let cuerpoAleatorio = '';

    for (let i = 0; i < 12; i++) {
        const factorFecha = partesFecha[i % partesFecha.length];
        const entropiaByte = randomBytes ? randomBytes[i] : Math.floor(Math.random() * 0xffffffff);

        // Mezcla iterativa con la fecha/hora y el índice de posición
        semilla = (Math.imul(semilla ^ entropiaByte ^ (factorFecha * (i + 7)), 1664525) + 1013904223 + i + factorFecha) >>> 0;

        // Desplazamiento adicional usando milisegundos y posición actual
        const indice = (semilla + (ahora.getMilliseconds() * (i + 1)) + (factorFecha * 13)) % len;
        cuerpoAleatorio += pool.charAt(indice);
    }

    // 12 caracteres combinados + 1 'X' al final = 13 caracteres
    const rfcGenerado = cuerpoAleatorio + 'X';

    $('#rfc').val(rfcGenerado);
    return rfcGenerado;
}

document.getElementById('formNuevoCliente').addEventListener('submit', function (e) {
    e.preventDefault();

    obtenerOGenerarRFC();
    const formData = new FormData(this);

    Swal.fire({
        title: 'Guardando cliente...',
        allowOutsideClick: false,

        didOpen: () => { Swal.showLoading(); },
        customClass: {
            popup: 'swal-zindex'
        }
    });

    fetch('/cfsistem/app/controllers/clientesController.php?action=guardar', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(res => {
            if (res.success === true) {
                Swal.fire({
                    title: '¡Éxito!',
                    text: res.message,
                    icon: 'success',
                    customClass: {
                        popup: 'swal-zindex'
                    }
                });
                if (typeof cargarClientes === 'function') cargarClientes();
                const selectCliente = document.getElementById('selectCliente');

                // --- LÓGICA DE ACTUALIZACIÓN DINÁMICA ---
                if (selectCliente) {
                    // Obtenemos el almacén que se está visualizando actualmente en la pantalla de ventas
                    // Si tienes un input que guarda el ID del almacén actual, úsalo aquí.
                    // Si no, usamos el que se acaba de enviar en el formulario.
                    const idAlmacenDestino = formData.get('almacen_id');
                    const idAlmacenActualVentas = document.getElementById('almacen_id_actual')?.value || idAlmacenDestino;

                    // Solo agregamos al select si el cliente pertenece al almacén que estamos operando
                    if (idAlmacenDestino == idAlmacenActualVentas) {
                        const nombre = formData.get('nombre_comercial');
                        const option = new Option(nombre, res.id, true, true);

                        // Inyectar metadatos (VITAL para facturación)
                        option.setAttribute('data-rfc', formData.get('rfc'));
                        option.setAttribute('data-rs', formData.get('razon_social'));
                        option.setAttribute('data-cp', formData.get('codigo_postal'));
                        option.setAttribute('data-regimen', formData.get('regimen_fiscal'));

                        selectCliente.add(option);
                        selectCliente.dispatchEvent(new Event('change'));
                    } else {
                        console.log("Cliente guardado en otro almacén. No se agrega al select actual.");
                    }
                }

                // --- CERRAR Y LIMPIAR ---
                const modalElement = document.getElementById('modalNuevoCliente');
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) modal.hide();

                this.reset();

                // Si el usuario es admin y tiene la tabla general de clientes abierta, se refresca
                if (typeof fetchData === 'function') {
                    const filtro = document.getElementById('filtroAlmacen')?.value || 0;
                    fetchData(filtro);
                }

            } else {
                Swal.fire({
                    title: 'Error',
                    text: res.message || 'Error desconocido',
                    icon: 'error',
                    customClass: {
                        popup: 'swal-zindex'
                    }
                });
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
        });
});
function abrirModalNuevoCliente() {
    new bootstrap.Modal(document.getElementById('modalNuevoCliente')).show();
} function obtenerOGenerarRFC() {
    let rfc = $('#rfc').val() ? $('#rfc').val().trim() : '';
    let nombre = $('#nombre_comercial').val() ? $('#nombre_comercial').val().trim() : '';

    // Si el RFC tiene valor, lo limpiamos a mayúsculas y lo regresamos
    if (rfc !== '') {
        return rfc.toUpperCase();
    }

    // Si el RFC está vacío, lo generamos a partir del nombre comercial
    let limpio = nombre
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "") // quita acentos
        .toUpperCase()
        .replace(/[^A-Z\s]/g, "");     // solo letras y espacios

    let letras = limpio.replace(/\s+/g, '');

    // 5 letras del nombre comercial (rellenando con 'X' si falta)
    let prefijo = '';
    if (letras.length >= 5) {
        prefijo = letras.substring(0, 5);
    } else if (letras.length > 0) {
        prefijo = letras.padEnd(5, 'X');
    } else {
        prefijo = 'XAXXX';
    }

    // Fecha en formato AÑO + DÍA + MES (YYDDMM) -> 6 caracteres
    const ahora = new Date();
    const yy = String(ahora.getFullYear()).slice(-2);
    const dd = String(ahora.getDate()).padStart(2, '0');
    const mm = String(ahora.getMonth() + 1).padStart(2, '0');
    const fechaADM = yy + dd + mm;

    // 1 letra extra al final -> 1 carácter
    const alfabeto = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const letraExtra = alfabeto.charAt(Math.floor(Math.random() * alfabeto.length));

    // Total: 5 (letras) + 6 (YYDDMM) + 1 (letra) = 12 caracteres
    let rfcGenerado = prefijo + fechaADM + letraExtra;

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
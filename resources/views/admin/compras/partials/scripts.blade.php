<script>
document.addEventListener('DOMContentLoaded', function () {
    const cuerpo = document.getElementById('productosBody');
    const agregar = document.getElementById('agregarProducto');
    const impuesto = document.getElementById('impuesto');
    const tasa = document.getElementById('tasa_isv');
    const sucursal = document.getElementById('sucursal_id');
    const empleado = document.getElementById('empleado_id');

    function actualizarIndices() {
        cuerpo.querySelectorAll('.producto-fila').forEach((fila, index) => {
            fila.querySelector('.variante').name = `detalles[${index}][producto_variante_id]`;
            fila.querySelector('.cantidad').name = `detalles[${index}][cantidad]`;
            fila.querySelector('.costo').name = `detalles[${index}][costo_unitario]`;
        });
    }

    function calcular() {
        let subtotalGeneral = 0;

        cuerpo.querySelectorAll('.producto-fila').forEach(fila => {
            const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
            const costo = parseFloat(fila.querySelector('.costo').value) || 0;
            const subtotal = cantidad * costo;

            fila.querySelector('.subtotal-fila').value = subtotal.toFixed(2);
            subtotalGeneral += subtotal;
        });

        // Con 15% o Exento, el impuesto se calcula solo; con Manual lo escribe el usuario
        if (tasa.value !== 'manual') {
            impuesto.value = (subtotalGeneral * parseFloat(tasa.value)).toFixed(2);
        }

        const impuestoValor = parseFloat(impuesto.value) || 0;

        document.getElementById('subtotalGeneral').value = subtotalGeneral.toFixed(2);
        document.getElementById('totalGeneral').value = (subtotalGeneral + impuestoValor).toFixed(2);
    }

    function cambiarModoImpuesto() {
        impuesto.readOnly = tasa.value !== 'manual';
        calcular();
    }

    // Solo se muestran los empleados de la sucursal elegida
    function filtrarEmpleados() {
        empleado.querySelectorAll('option[data-sucursal]').forEach(opcion => {
            const coincide = opcion.dataset.sucursal === sucursal.value;
            opcion.hidden = !coincide;
            opcion.disabled = !coincide;
        });

        if (empleado.selectedOptions[0] && empleado.selectedOptions[0].disabled) {
            empleado.value = '';
        }
    }

    agregar.addEventListener('click', function () {
        const nuevaFila = cuerpo.querySelector('.producto-fila').cloneNode(true);

        nuevaFila.querySelectorAll('input').forEach(input => {
            if (input.classList.contains('cantidad')) {
                input.value = 1;
            } else if (input.classList.contains('costo')) {
                input.value = '';
                input.placeholder = '';
            } else {
                input.value = '0.00';
            }
        });
        nuevaFila.querySelector('.variante').selectedIndex = 0;

        cuerpo.appendChild(nuevaFila);
        actualizarIndices();
        calcular();
    });

    cuerpo.addEventListener('input', calcular);

    cuerpo.addEventListener('change', function (event) {
        if (event.target.classList.contains('variante')) {
            const opcion = event.target.selectedOptions[0];
            const costo = event.target.closest('.producto-fila').querySelector('.costo');

            // El precio de venta NO es el costo de compra: se muestra solo como referencia
            costo.value = '';
            costo.placeholder = opcion.dataset.precio ? 'Venta: ' + opcion.dataset.precio : '';
        }
        calcular();
    });

    cuerpo.addEventListener('click', function (event) {
        if (event.target.classList.contains('eliminar') && cuerpo.querySelectorAll('.producto-fila').length > 1) {
            event.target.closest('.producto-fila').remove();
            actualizarIndices();
            calcular();
        }
    });

    impuesto.addEventListener('input', calcular);
    tasa.addEventListener('change', cambiarModoImpuesto);
    sucursal.addEventListener('change', filtrarEmpleados);

    filtrarEmpleados();
    cambiarModoImpuesto();
});
</script>
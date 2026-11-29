<script>
document.addEventListener('DOMContentLoaded', function () {
    const cuerpo = document.getElementById('productosBody');
    const agregar = document.getElementById('agregarProducto');
    const impuesto = document.getElementById('impuesto');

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

        const impuestoValor = parseFloat(impuesto.value) || 0;

        document.getElementById('subtotalGeneral').value = subtotalGeneral.toFixed(2);
        document.getElementById('totalGeneral').value = (subtotalGeneral + impuestoValor).toFixed(2);
    }

    agregar.addEventListener('click', function () {
        const nuevaFila = cuerpo.querySelector('.producto-fila').cloneNode(true);

        nuevaFila.querySelectorAll('input').forEach(input => {
            if (input.classList.contains('cantidad')) {
                input.value = 1;
            } else if (input.classList.contains('costo')) {
                input.value = '';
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
            const fila = event.target.closest('.producto-fila');

            fila.querySelector('.costo').value = opcion.dataset.precio || '';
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

    calcular();
});
</script>

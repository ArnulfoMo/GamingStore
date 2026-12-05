'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const producto = document.getElementById('producto_id');
    const edicion = document.getElementById('edicion_id');

    if (!producto || !edicion) return;

    function filtrarEdiciones() {
        const videojuegoId = producto.selectedOptions[0]?.dataset.videojuegoId || '';

        [...edicion.options].forEach((opcion) => {
            if (!opcion.value) return;

            const coincide = videojuegoId !== '' && opcion.dataset.videojuegoId === videojuegoId;
            opcion.hidden = !coincide;

            if (!coincide && opcion.selected) edicion.value = '';
        });
    }

    producto.addEventListener('change', filtrarEdiciones);
    filtrarEdiciones();
});

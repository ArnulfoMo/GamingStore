<div class="modal fade" id="compraRapida" tabindex="-1" aria-labelledby="compraRapidaTitulo" aria-hidden="true"
     data-variants-base="{{ route('api.catalogo.videojuegos.index') }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="compraRapidaTitulo">Seleccionar presentación</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p id="compraRapidaJuego" class="fw-bold"></p>
                <p>Elige la plataforma, edición y formato que deseas comprar.</p>
                <label for="compraRapidaVariante" class="form-label">Presentación</label>
                <select id="compraRapidaVariante" class="form-select" data-variant-select disabled></select>
                <div class="game-purchase-actions mt-3" data-purchase-actions
                     data-cart-url="{{ route('carrito.agregar') }}"
                     data-checkout-url="{{ route('checkout.index') }}"
                     data-login-url="{{ route('login') }}"
                     data-csrf="{{ csrf_token() }}">
                    <button type="button" class="game-buy-button" data-purchase-action="cart" id="compraRapidaConfirmar" disabled>Agregar al carrito</button>
                    <p class="purchase-feedback" data-purchase-feedback role="status" aria-live="polite" hidden></p>
                </div>
            </div>
        </div>
    </div>
</div>

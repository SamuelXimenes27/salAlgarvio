<?php
?>
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item active">Carrinho de Compras</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Carrinho de Compras</h1>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body" id="cart-items-container">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">A carregar...</span>
                            </div>
                            <p class="mt-2">A carregar carrinho...</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="?p=produtos" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Continuar a Comprar
                    </a>
                    <button class="btn btn-outline-danger" id="clear-cart-btn">
                        <i class="bi bi-trash"></i> Limpar Carrinho
                    </button>
                </div>
            </div>

            <div class="col-lg-4 mt-5 mt-lg-0">
                <div class="card shadow-sm sticky-lg-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> Resumo do Pedido</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span id="cart-subtotal">€0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Portes de Envio</span>
                                <span id="cart-shipping">€2.50</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total</span>
                                <span id="cart-total">€0.00</span>
                            </div>
                            <small class="text-muted d-block mt-1">IVA incluído à taxa legal</small>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="?p=checkout" class="btn btn-primary btn-lg" id="checkout-btn">
                                <i class="bi bi-lock"></i> Finalizar Compra
                            </a>
                            <a href="?p=produtos" class="btn btn-outline-primary">
                                <i class="bi bi-cart-plus"></i> Adicionar Mais Produtos
                            </a>
                        </div>

                        <div class="mt-4">
                            <p class="small mb-2">Métodos de pagamento aceites:</p>
                            <div class="d-flex gap-2">
                                <i class="bi bi-credit-card fs-4 text-muted" title="Cartão de Crédito"></i>
                                <i class="bi bi-bank fs-4 text-muted" title="Multibanco"></i>
                                <i class="bi bi-phone fs-4 text-muted" title="MB Way"></i>
                                <i class="bi bi-paypal fs-4 text-muted" title="PayPal"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="editQuantityModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alterar Quantidade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="modal-product-image" src="" class="img-fluid rounded mb-2" style="max-height: 100px;">
                    <h6 id="modal-product-name"></h6>
                    <p class="text-muted mb-0" id="modal-product-price"></p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantidade:</label>
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="decrease-qty">-</button>
                        <input type="number" class="form-control text-center" id="modal-quantity" value="1" min="1">
                        <button class="btn btn-outline-secondary" type="button" id="increase-qty">+</button>
                    </div>
                    <small class="text-muted d-block mt-1" id="stock-info"></small>
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary" id="save-quantity-btn">Guardar Alterações</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmActionLabel">Confirmar Ação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="confirmActionMessage" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmActionBtn">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<script src="js/shop/cart.js"></script>
<script>
    $(document).ready(function() {
        loadCartItems();
    });
</script>
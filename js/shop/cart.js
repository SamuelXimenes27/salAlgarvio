let currentEditProductId = null;
let currentMaxStock = Number.MAX_SAFE_INTEGER;
let confirmAction = null;
let confirmPayload = null;

function loadCartItems() {
    $.ajax({
        url: 'services/shop_cart/get_items.php',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                if (response.items.length === 0) {
                    showEmptyCart();
                } else {
                    renderCartItems(response.items);
                    updateOrderSummary(response.total);
                }
            } else {
                showError('Erro ao carregar carrinho');
            }
        },
        error: function () {
            showError('Erro de conexão');
        }
    });
}

function renderCartItems(items) {
    let html = '';
    let subtotal = 0;

    items.forEach(item => {
        const itemTotal = item.preco * item.quantidade;
        subtotal += itemTotal;

        html += `
        <div class="cart-item row align-items-center py-3 border-bottom" data-product-id="${item.id}">
            <div class="col-md-2 col-4">
                <img src="${item.imagem || 'https://via.placeholder.com/100x100/1A5276/FFFFFF?text=Produto'}" 
                     class="img-fluid rounded" 
                     alt="${item.nome}"
                     style="max-height: 80px;">
            </div>
            <div class="col-md-4 col-8">
                <h6 class="mb-1">${item.nome}</h6>
                <p class="text-muted small mb-0">Ref: PROD-${item.id.toString().padStart(4, '0')}</p>
            </div>
            <div class="col-md-2 col-4 text-center">
                <span class="product-price">€${parseFloat(item.preco).toFixed(2)}</span>
            </div>
            <div class="col-md-2 col-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Qtd</span>
                    <input type="text" class="form-control text-center quantity-display" 
                           value="${item.quantidade}" readonly>
                    <button class="btn btn-outline-secondary edit-qty-btn" 
                            type="button"
                            data-product-id="${item.id}"
                            data-product-name="${item.nome}"
                            data-product-price="€${parseFloat(item.preco).toFixed(2)}"
                            data-product-image="${item.imagem || ''}"
                            data-current-qty="${item.quantidade}">
                        <i class="bi bi-pencil"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-2 col-4 text-end">
                <span class="fw-bold">€${parseFloat(itemTotal).toFixed(2)}</span>
                <button class="btn btn-link text-danger remove-item-btn" 
                        data-product-id="${item.id}"
                        title="Remover">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
        `;
    });

    $('#cart-items-container').html(html);
    updateCartCount(items.reduce((sum, item) => sum + item.quantidade, 0));
}

function showEmptyCart() {
    const html = `
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
        <h4>O seu carrinho está vazio</h4>
        <p class="text-muted mb-4">Adicione produtos para continuar</p>
        <a href="?p=produtos" class="btn btn-primary">
            <i class="bi bi-shop"></i> Ver Produtos
        </a>
    </div>
    `;

    $('#cart-items-container').html(html);
    $('#cart-subtotal').text('€0.00');
    $('#cart-total').text('€0.00');
    $('#checkout-btn').addClass('disabled');
    updateCartCount(0);
}

function updateOrderSummary(total) {
    const shipping = 2.50;
    const subtotal = total;
    const finalTotal = subtotal + shipping;

    $('#cart-subtotal').text('€' + subtotal.toFixed(2));
    $('#cart-total').text('€' + finalTotal.toFixed(2));

    if (subtotal > 0) {
        $('#checkout-btn').removeClass('disabled');
    } else {
        $('#checkout-btn').addClass('disabled');
    }
}

function updateCartCount(count) {
    $('#cart-count').text(count);
    $('#cart-count-mobile').text(count);
}

function showError(message) {
    $('#cart-items-container').html(`
        <div class="alert alert-danger text-center py-5">
            <i class="bi bi-exclamation-triangle display-4 mb-3"></i>
            <h4>${message}</h4>
            <button class="btn btn-outline-danger mt-2" onclick="loadCartItems()">
                Tentar Novamente
            </button>
        </div>
    `);
}

$(document).ready(function () {

    $(document).on('click', '.edit-qty-btn', function () {
        const productId = $(this).data('product-id');
        const productName = $(this).data('product-name');
        const productPrice = $(this).data('product-price');
        const productImage = $(this).data('product-image');
        const currentQty = $(this).data('current-qty');

        currentEditProductId = productId;
        currentMaxStock = Number.MAX_SAFE_INTEGER;

        $('#modal-product-name').text(productName);
        $('#modal-product-price').text(productPrice);
        $('#modal-product-image').attr('src', productImage || 'https://via.placeholder.com/100x100/1A5276/FFFFFF?text=Produto');
        $('#modal-quantity').val(currentQty);

        $.ajax({
            url: `services/shop_cart/get_stock.php?id=${productId}`,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    currentMaxStock = response.stock;
                    $('#stock-info').text(`Stock disponível: ${response.stock} unidades`);
                    $('#modal-quantity').attr('max', response.stock);
                }
            }
        });

        $('#editQuantityModal').modal('show');
    });

    $('#increase-qty').click(function () {
        const input = $('#modal-quantity');
        let value = parseInt(input.val());
        if (value < currentMaxStock) {
            input.val(value + 1);
        }
    });

    $('#decrease-qty').click(function () {
        const input = $('#modal-quantity');
        let value = parseInt(input.val());
        if (value > 1) {
            input.val(value - 1);
        }
    });

    $('#save-quantity-btn').click(function () {
        const newQuantity = parseInt($('#modal-quantity').val());

        if (newQuantity < 1) {
            alert('A quantidade deve ser pelo menos 1');
            return;
        }

        $.ajax({
            url: 'services/shop_cart/update_item.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                product_id: currentEditProductId,
                quantity: newQuantity
            }),
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#editQuantityModal').modal('hide');
                    loadCartItems();
                    showAlert('Quantidade atualizada com sucesso!', 'success');
                } else {
                    showAlert(response.message, 'danger');
                }
            },
            error: function (xhr) {
                const msg = xhr?.responseJSON?.message || 'Stock insuficiente ou erro ao atualizar a quantidade';
                showAlert(msg, 'danger');
            }
        });
    });

    $(document).on('click', '.remove-item-btn', function () {
        const productId = $(this).data('product-id');
        const productName = $(this).closest('.cart-item').find('h6').text();
        openConfirmModal('remove', { productId, productName });
    });

    $('#clear-cart-btn').click(function () {
        openConfirmModal('clear');
    });

    $('#confirmActionBtn').click(function () {
        if (!confirmAction) return;

        if (confirmAction === 'remove' && confirmPayload?.productId) {
            $.ajax({
                url: 'services/shop_cart/remove_item.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ product_id: confirmPayload.productId }),
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        loadCartItems();
                        showAlert('Produto removido do carrinho', 'success');
                    }
                },
                complete: closeConfirmModal
            });
        }

        if (confirmAction === 'clear') {
            $.ajax({
                url: 'services/shop_cart/clear_cart.php',
                method: 'POST',
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        loadCartItems();
                        showAlert('Carrinho limpo com sucesso', 'success');
                    }
                },
                complete: closeConfirmModal
            });
        }
    });

    $('#checkout-btn').click(function (e) {
        if ($(this).hasClass('disabled')) {
            e.preventDefault();
            return;
        }

    });
});

function showAlert(message, type) {
    const alertHtml = `
    <div class="alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 z-3" 
         role="alert" style="min-width: 300px; max-width: 90%;">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    `;

    $('body').append(alertHtml);

    setTimeout(() => {
        $('.alert').alert('close');
    }, 3000);
}

function openConfirmModal(action, payload = {}) {
    confirmAction = action;
    confirmPayload = payload;

    const modalEl = document.getElementById('confirmActionModal');
    const msgEl = document.getElementById('confirmActionMessage');
    const btnEl = document.getElementById('confirmActionBtn');

    if (!modalEl || !msgEl || !btnEl) return;

    if (action === 'remove') {
        msgEl.textContent = `Tem certeza que deseja remover "${payload.productName || ''}" do carrinho?`;
        btnEl.classList.remove('btn-primary');
        btnEl.classList.add('btn-danger');
    } else {
        msgEl.textContent = 'Tem certeza que deseja limpar todo o carrinho?';
        btnEl.classList.remove('btn-danger');
        btnEl.classList.add('btn-warning');
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}

function closeConfirmModal() {
    const modalEl = document.getElementById('confirmActionModal');
    if (modalEl) {
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal?.hide();
    }
    confirmAction = null;
    confirmPayload = null;
}
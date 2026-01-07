$(document).ready(function () {

    function updateCartCount() {
        $.ajax({
            url: '/sal_algarvio/services/shop_cart/get_count.php',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#cart-count').text(response.count);
                    $('#cart-count-mobile').text(response.count);
                }
            },
            error: function (xhr, status, error) {
                console.log('Erro ao atualizar carrinho:', error);
                $('#cart-count').text('0');
                $('#cart-count-mobile').text('0');
            }
        });
    }

    function logout() {
        fetch('auth/logout.php')
            .then(() => {
                window.location.href = 'index.php';
            });
    }

    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            logout();
        });
    }

    $(document).off('click', '.add-to-cart');

    $(document).on('click', '.add-to-cart', function () {
        const productId = $(this).data('id');

        $.ajax({
            url: '/sal_algarvio/services/shop_cart/add_item.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ product_id: productId, quantity: 1 }),
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    updateCartCount();
                    showAlert('Produto adicionado ao carrinho!', 'success');
                } else {
                    showAlert(response.message || 'Erro ao adicionar produto', 'danger');
                }
            },
            error: function (xhr) {
                const msg = xhr?.responseJSON?.message || 'Stock insuficiente ou erro ao adicionar.';
                showAlert(msg, 'danger');
            }
        });
    });

    $('#search-form').submit(function (e) {
        e.preventDefault();
        const query = $('#search-input').val().trim();
        if (query.length > 0) {
            window.location.href = '?p=produtos&search=' + encodeURIComponent(query);
        }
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

    updateCartCount();

    if ($('#featured-products').length) {
        loadFeaturedProducts();
    }
});
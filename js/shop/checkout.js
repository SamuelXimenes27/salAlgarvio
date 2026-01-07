function loadOrderSummary() {
    $.ajax({
        url: 'services/shop_cart/get_items.php',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                renderOrderSummary(response.items, response.total);
                setupFormValidation();
                setupPaymentMethodToggle();
            } else {
                $('#order-summary').html(`
                    <div class="alert alert-danger">
                        Erro ao carregar resumo
                    </div>
                `);
            }
        },
        error: function () {
            $('#order-summary').html(`
                <div class="alert alert-danger">
                    Erro de conexão
                </div>
            `);
        }
    });
}

function renderOrderSummary(items, subtotal) {
    let shippingCost = 2.50;
    let html = '';

    items.forEach(item => {
        const itemTotal = item.preco * item.quantidade;
        html += `
        <div class="d-flex justify-content-between mb-2">
            <div>
                <small>${item.nome} × ${item.quantidade}</small>
            </div>
            <small>€${itemTotal.toFixed(2)}</small>
        </div>`;
    });

    html += `<hr>`;

    html += `
    <div class="d-flex justify-content-between mb-2">
        <span>Subtotal</span>
        <span id="summary-subtotal">€${subtotal.toFixed(2)}</span>
    </div>`;

    html += `
    <div class="d-flex justify-content-between mb-2">
        <span>Portes de Envio</span>
        <span id="summary-shipping">€${shippingCost.toFixed(2)}</span>
    </div>`;

    const total = subtotal + shippingCost;
    html += `
    <hr>
    <div class="d-flex justify-content-between fw-bold fs-5">
        <span>Total</span>
        <span id="summary-total">€${total.toFixed(2)}</span>
    </div>
    <small class="text-muted d-block mt-1">IVA incluído à taxa legal</small>`;

    $('#order-summary').html(html);

    updateShippingCost(shippingCost, subtotal);
}

function updateShippingCost(cost, subtotal) {
    $('#summary-shipping').text('€' + cost.toFixed(2));
    const total = subtotal + cost;
    $('#summary-total').text('€' + total.toFixed(2));
}

function setupFormValidation() {
    $('#data_nascimento').on('change', function () {
        const birthDate = new Date($(this).val());
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        if (age < 18) {
            $(this).addClass('is-invalid');
            $(this).next('.form-text').html('<span class="text-danger">Deve ter 18 anos ou mais</span>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.form-text').text('Deve ter 18 anos ou mais');
        }
    });

    $('#email').on('blur', function () {
        const email = $(this).val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailRegex.test(email)) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    $('#telefone').on('blur', function () {
        const phone = $(this).val().replace(/\s/g, '');
        const phoneRegex = /^(9[1236]\d{7}|2\d{8})$/;

        if (!phoneRegex.test(phone)) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
}

function setupPaymentMethodToggle() {
    $('input[name="metodo_pagamento"]').change(function () {
        if ($(this).val() === 'mbway') {
            $('#mbway-details').show();
            $('input[name="mbway_telefone"]').prop('required', true);
        } else {
            $('#mbway-details').hide();
            $('input[name="mbway_telefone"]').prop('required', false);
        }
    });

    $('input[name="metodo_envio"]').change(function () {
        let shippingCost = 2.50;

        switch ($(this).val()) {
            case 'transportadora':
                shippingCost = 4.50;
                break;
            case 'recolha':
                shippingCost = 0;
                break;
        }

        const subtotalText = $('#summary-subtotal').text();
        const subtotal = parseFloat(subtotalText.replace('€', ''));

        updateShippingCost(shippingCost, subtotal);
    });
}

$(document).ready(function () {
    $('#checkout-form').submit(function (e) {
        e.preventDefault();

        const birthDate = new Date($('#data_nascimento').val());
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        if (age < 18) {
            alert('Deve ter 18 anos ou mais para finalizar a compra.');
            $('#data_nascimento').focus();
            return false;
        }

        const requiredFields = $('#checkout-form').find('[required]');
        let isValid = true;

        requiredFields.each(function () {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            alert('Por favor, preencha todos os campos obrigatórios.');
            return false;
        }

        const submitBtn = $('#submit-order-btn');
        const originalText = submitBtn.html();
        submitBtn.prop('disabled', true);
        submitBtn.html('<span class="spinner-border spinner-border-sm" role="status"></span> A processar...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    window.location.href = '?p=order-confirmation&id=' + response.order_id;
                } else {
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                    alert('Erro: ' + response.message);
                }
            },
            error: function () {
                submitBtn.prop('disabled', false);
                submitBtn.html(originalText);
                alert('Erro de conexão ao processar a encomenda.');
            }
        });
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
    }, 5000);
}
function mudarFormulario(tipo) {
    $('.auth-tab').removeClass('active');
    $(`.auth-tab[data-form="${tipo}"]`).addClass('active');

    $('.auth-form').removeClass('active');
    $(`#${tipo}Form`).addClass('active');

    const params = new URLSearchParams(window.location.search);
    if (tipo === 'registro') {
        params.set('form', 'registro');
    } else {
        params.delete('form');
    }

    const novaUrl = `${window.location.pathname}?${params.toString()}`;
    history.replaceState(null, '', novaUrl);

    $('#auth-message').html('');
}

$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const formParam = urlParams.get('form');

    if (formParam === 'registro') {
        mudarFormulario('register');
    }

    $('.auth-tab').click(function () {
        const formType = $(this).data('form');
        mudarFormulario(formType);
    });


    $('#loginForm').submit(function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $('#loginBtn').prop('disabled', true);
        $('#loginBtn').html('<span class="spinner-border spinner-border-sm"></span> A processar...');

        $('#auth-message').html('');

        $.ajax({
            url: 'auth/login.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    showMessage('success', 'Login realizado com sucesso! Redirecionando...');

                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 1500);
                } else {
                    showMessage('error', response.message);
                    $('#loginBtn').prop('disabled', false);
                    $('#loginBtn').html('<i class="bi bi-box-arrow-in-right"></i> Entrar');
                }
            },
            error: function (xhr, status, error) {
                showMessage('error', 'Erro de conexão. Por favor, tente novamente.');
                $('#loginBtn').prop('disabled', false);
                $('#loginBtn').html('<i class="bi bi-box-arrow-in-right"></i> Entrar');
                console.error('Erro AJAX login:', error);
            }
        });
    });


    $('#registerForm').submit(function (e) {
        e.preventDefault();

        const password = $('#reg-password').val();
        const confirmPassword = $('#reg-confirm-password').val();

        if (password !== confirmPassword) {
            showMessage('error', 'As senhas não coincidem.');
            return;
        }

        if (password.length < 6) {
            showMessage('error', 'A senha deve ter pelo menos 6 caracteres.');
            return;
        }

        const formData = $(this).serialize();

        $('#registerBtn').prop('disabled', true);
        $('#registerBtn').html('<span class="spinner-border spinner-border-sm"></span> A processar...');

        $('#auth-message').html('');

        $.ajax({
            url: 'auth/register.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    showMessage('success', 'Conta criada com sucesso! Redirecionando para login...');

                    setTimeout(() => {
                        $('.auth-tab[data-form="login"]').click();
                        $('#registerBtn').prop('disabled', false);
                        $('#registerBtn').html('<i class="bi bi-person-plus"></i> Criar Conta');
                    }, 2000);
                } else {
                    showMessage('error', response.message);
                    $('#registerBtn').prop('disabled', false);
                    $('#registerBtn').html('<i class="bi bi-person-plus"></i> Criar Conta');
                }
            },
            error: function (xhr, status, error) {
                showMessage('error', 'Erro de conexão. Por favor, tente novamente.');
                $('#registerBtn').prop('disabled', false);
                $('#registerBtn').html('<i class="bi bi-person-plus"></i> Criar Conta');
                console.error('Erro AJAX registro:', error);
            }
        });
    });

    function showMessage(type, text) {
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';

        $('#auth-message').html(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="bi ${icon} me-2"></i>
                ${text}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        if (type === 'success') {
            setTimeout(() => {
                $('#auth-message .alert').alert('close');
            }, 5000);
        }
    }

    $('input').on('input', function () {
        $('#auth-message').html('');
    });
});
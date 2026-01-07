$(document).ready(function() {
    $('#formPerfil').submit(function(e) {
        e.preventDefault();

        const btn = $('#btnSalvarPerfil');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> A guardar...');

        const formData = $(this).serialize();

        $.ajax({
            url: 'auth/update_profile.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showMessage('success', 'Perfil atualizado com sucesso!');
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showMessage('error', response.message || 'Erro ao atualizar perfil');
                }
                btn.prop('disabled', false).html(originalText);
            },
            error: function() {
                showMessage('error', 'Erro de conexão. Tente novamente.');
                btn.prop('disabled', false).html(originalText);
            }
        });
    });

    function showMessage(type, text) {
        const icon = type === 'success' ? 'bi-check-circle' :
            type === 'error' ? 'bi-exclamation-triangle' :
            type === 'info' ? 'bi-info-circle' : 'bi-exclamation-triangle';

        const alertClass = type === 'success' ? 'alert-success' :
            type === 'error' ? 'alert-danger' :
            type === 'info' ? 'alert-info' : 'alert-warning';

        $('#message-container').html(`
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="bi ${icon} me-2"></i>
            ${text}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

        setTimeout(() => {
            $('#message-container .alert').alert('close');
        }, 5000);
    }
});

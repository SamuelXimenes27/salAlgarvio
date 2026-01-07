<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    header('Location: index.php?p=admin-dashboard');
    exit;
}

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$formulario_ativo = 'login';
if (isset($_GET['form']) && $_GET['form'] === 'registro') {
    $formulario_ativo = 'registro';
} elseif (isset($_GET['registro']) && $_GET['registro'] == '1') {
    $formulario_ativo = 'registro';
}
?>

<div id="auth-form-card" class="min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-5">
                <div class="login-card p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-person-circle text-white fs-2"></i>
                        </div>
                        <h2 class="logo-admin">Sal Algarvio</h2>
                        <p class="text-muted">Bem-vindo à nossa loja</p>
                    </div>

                    <div class="auth-tabs">
                        <button class="auth-tab <?php echo $formulario_ativo === 'login' ? 'active' : ''; ?>"
                            data-form="login">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </button>
                        <button class="auth-tab <?php echo $formulario_ativo === 'registro' ? 'active' : ''; ?>"
                            data-form="register">
                            <i class="bi bi-person-plus me-1"></i> Registro
                        </button>
                    </div>



                    <div id="auth-message"></div>

                    <form id="loginForm" class="auth-form <?php echo $formulario_ativo === 'login' ? 'active' : ''; ?>" method="POST">
                        <div class="mb-3">
                            <label for="login-username" class="form-label">Nome de Utilizador</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="login-username" name="username" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="login-password" class="form-label">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="login-password" name="password" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="loginBtn">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </button>
                        </div>
                    </form>

                    <form id="registerForm" class="auth-form <?php echo $formulario_ativo === 'registro' ? 'active' : ''; ?>" method="POST">
                        <div class="mb-3">
                            <label for="reg-nome" class="form-label">Nome Completo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" class="form-control" id="reg-nome" name="nome" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="reg-email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="reg-email" name="email" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="reg-username" class="form-label">Nome de Utilizador</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="reg-username" name="username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="reg-password" class="form-label">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="reg-password" name="password" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="reg-confirm-password" class="form-label">Confirmar Senha</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="reg-confirm-password" name="confirm_password" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" id="registerBtn">
                                <i class="bi bi-person-plus"></i> Criar Conta
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="index.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Voltar ao site
                        </a>
                    </div>
                </div>

                <div class="text-center text-black mt-4">
                    <small>© <?php echo date('Y'); ?> Sal Algarvio - Produtos Regionais</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/auth.js"></script>
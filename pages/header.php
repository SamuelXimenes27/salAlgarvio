<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$is_user = isset($_SESSION['user_id']);
$carrinho_count = isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0;
$pagina = $_GET['p'] ?? 'home';
?>

<header <?php echo ($pagina === 'dashboard') ? 'class="mb-0"' : ''; ?>>
    <div class="bg-primary text-white py-2 <?php echo ($pagina === 'dashboard') ? '' : 'd-none d-md-block'; ?>">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small>
                        <i class="bi bi-telephone"></i> +351 289 123 456 |
                        <i class="bi bi-envelope ms-2"></i> info@salalgarvio.pt
                    </small>
                </div>
                <div class="col-md-6 text-md-end text-start mt-2 mt-md-0">
                    <small>
                        <?php if ($is_logged_in): ?>
                            <i class="bi bi-person-circle"></i> Olá,
                            <?php if ($is_admin): ?>
                                <?php echo htmlspecialchars($_SESSION['user_nome'] ?? 'Admin'); ?>
                                <a href="?p=dashboard" class="text-white ms-2">Dashboard</a> |
                            <?php else: ?>
                                <?php echo htmlspecialchars($_SESSION['user_nome'] ?? ''); ?>
                                <a href="?p=dashboard" class="text-white ms-2">Minha Conta</a> |
                            <?php endif; ?>
                            <a href="" id="logout-btn" class="text-white ms-1">Sair</a>
                        <?php else: ?>
                            <a href="?p=login" class="text-white">Login</a> |
                            <a href="?p=login&form=registro" class="text-white ms-1">Registo</a>
                        <?php endif; ?>
                        <span class="ms-2">|</span>
                        <a href="?p=carrinho" class="text-white ms-2">
                            <i class="bi bi-cart3"></i> Carrinho
                            <span id="cart-count" class="badge bg-warning text-dark"><?php echo $carrinho_count; ?></span>
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <?php if ($pagina !== 'dashboard'): ?>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <div class="d-flex align-items-center">
                        <img src="img/logo-32x32.png" alt="Sal Algarvio" class="me-2" style="width: 32px; height: 32px;">
                        <div>
                            <span class="fw-bold fs-4 text-primary">Sal</span>
                            <span class="fw-bold fs-4 text-warning">Algarvio</span>
                            <small class="d-block text-muted" style="font-size: 0.7rem;">Produtos Regionais</small>
                        </div>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($pagina == 'home') ? 'active' : ''; ?>"
                                href="index.php">
                                <i class="bi bi-house-door"></i> Início
                            </a>
                        </li>

                        <?php if ($is_logged_in): ?>
                            <?php if ($is_admin): ?>
                                <li class="nav-item">
                                    <a class="nav-link text-danger" href="?p=dashboard">
                                        <i class="bi bi-speedometer2"></i> Admin
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo ($pagina == 'produtos') ? 'active' : ''; ?>"
                                href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-shop"></i> Produtos
                            </a>
                            <ul class="dropdown-menu" id="categoriasDropdown">
                                <li><span class="dropdown-item disabled">Carregando categorias...</span></li>
                            </ul>
                        </li>

                        <li class="nav-item d-lg-none">
                            <hr class="my-2">
                        </li>

                        <?php if ($is_logged_in): ?>
                            <li class="nav-item d-lg-none">
                                <a class="nav-link" href="?p=dashboard">
                                    <i class="bi bi-person-circle"></i>
                                    <?php echo $is_admin ? 'Dashboard' : 'Minha Conta'; ?>
                                </a>
                            </li>
                            <li class="nav-item d-lg-none">
                                <a class="nav-link" href="" id="logout-btn-mobile">
                                    <i class="bi bi-box-arrow-right"></i> Sair
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item d-lg-none">
                                <a class="nav-link" href="?p=login">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </a>
                            </li>
                            <li class="nav-item d-lg-none">
                                <a class="nav-link" href="?p=login&form=registro">
                                    <i class="bi bi-person-plus"></i> Registo
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <form class="d-flex me-3" role="search" id="search-form">
                        <div class="input-group">
                            <input type="search" class="form-control form-control-sm"
                                placeholder="Procurar produto..." aria-label="Search" id="search-input">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <div class="d-lg-none mt-2">
                        <a href="?p=carrinho" class="btn btn-primary w-100">
                            <i class="bi bi-cart3"></i> Ver Carrinho
                            <span id="cart-count-mobile" class="badge bg-warning text-dark ms-1"><?php echo $carrinho_count; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>

</header>
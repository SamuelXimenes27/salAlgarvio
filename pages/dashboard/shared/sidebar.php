<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$is_user = isset($_SESSION['user_id']);
$tab = $_GET['tab'] ?? 'dashboard';
?>

<div class="col-12 d-md-none bg-primary text-white p-3 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Menu</h5>
    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile">
        <i class="bi bi-list fs-4"></i>
    </button>
</div>

<div class="col-md-3 col-lg-2 p-0 sidebar d-none d-md-block">
    <div class="p-4">
        <div class="d-flex align-items-center mb-3">
            <div class="bg-warning rounded-circle p-2 me-3">
                <i class="bi bi-person-circle text-dark fs-4"></i>
            </div>
            <div>
                <h5 class="mb-0"><?php echo htmlspecialchars($_SESSION['user_nome'] ?? ''); ?></h5>
                <small>
                    <?php echo $is_admin ? 'Administrador' : 'Utilizador'; ?>
                </small>
            </div>
        </div>
        <hr class="text-white-50 my-3">
    </div>

    <nav class="nav flex-column px-3">
        <a class="nav-link py-3 <?php echo $tab == 'dashboard' ? 'active' : ''; ?>" href="?p=dashboard">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <?php if ($is_user): ?>
            <a class="nav-link py-3 <?php echo $tab == 'orders' ? 'active' : ''; ?>" href="?p=dashboard&tab=orders">
                <i class="bi bi-cart-check me-2"></i> Minhas Encomendas
            </a>
            <a class="nav-link py-3 <?php echo $tab == 'profile' ? 'active' : ''; ?>" href="?p=dashboard&tab=profile">
                <i class="bi bi-person-circle me-2"></i> Meu Perfil
            </a>
        <?php endif; ?>

        <?php if ($is_admin): ?>
            <a class="nav-link py-3 <?php echo $tab == 'products' ? 'active' : ''; ?>" href="?p=dashboard&tab=products">
                <i class="bi bi-box me-2"></i> Produtos
            </a>
            <a class="nav-link py-3 <?php echo $tab == 'admin-orders' ? 'active' : ''; ?>" href="?p=dashboard&tab=admin-orders">
                <i class="bi bi-cart-check me-2"></i> Encomendas
            </a>
            <a class="nav-link py-3 <?php echo $tab == 'categories' ? 'active' : ''; ?>" href="?p=dashboard&tab=categories">
                <i class="bi bi-tags me-2"></i> Categorias
            </a>
            <a class="nav-link py-3 <?php echo $tab == 'users' ? 'active' : ''; ?>" href="?p=dashboard&tab=users">
                <i class="bi bi-people me-2"></i> Utilizadores
            </a>
        <?php endif; ?>

        <hr class="text-white-50 my-3">

        <a class="nav-link py-3" href="?p=produtos">
            <i class="bi bi-shop me-2"></i> Voltar à Loja
        </a>
    </nav>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel">
    <div class="offcanvas-header bg-primary text-white">
        <h5 class="offcanvas-title" id="sidebarMobileLabel">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="p-4">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-warning rounded-circle p-2 me-3">
                    <i class="bi bi-person-circle text-dark fs-4"></i>
                </div>
                <div>
                    <h5 class="mb-0"><?php echo htmlspecialchars($_SESSION['user_nome'] ?? ''); ?></h5>
                    <small>
                        <?php echo $is_admin ? 'Administrador' : 'Utilizador'; ?>
                    </small>
                </div>
            </div>
            <hr class="text-white-50 my-3">
        </div>

        <nav class="nav flex-column px-3">
            <a class="nav-link py-3 <?php echo $tab == 'dashboard' ? 'active' : ''; ?>" href="?p=dashboard" data-bs-dismiss="offcanvas">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>

            <?php if ($is_user): ?>
                <a class="nav-link py-3 <?php echo $tab == 'orders' ? 'active' : ''; ?>" href="?p=dashboard&tab=orders" data-bs-dismiss="offcanvas">
                    <i class="bi bi-cart-check me-2"></i> Minhas Encomendas
                </a>
                <a class="nav-link py-3 <?php echo $tab == 'profile' ? 'active' : ''; ?>" href="?p=dashboard&tab=profile" data-bs-dismiss="offcanvas">
                    <i class="bi bi-person-circle me-2"></i> Meu Perfil
                </a>
            <?php endif; ?>

            <?php if ($is_admin): ?>
                <a class="nav-link py-3 <?php echo $tab == 'products' ? 'active' : ''; ?>" href="?p=dashboard&tab=products" data-bs-dismiss="offcanvas">
                    <i class="bi bi-box me-2"></i> Produtos
                </a>
                <a class="nav-link py-3 <?php echo $tab == 'admin-orders' ? 'active' : ''; ?>" href="?p=dashboard&tab=admin-orders" data-bs-dismiss="offcanvas">
                    <i class="bi bi-cart-check me-2"></i> Encomendas
                </a>
                <a class="nav-link py-3 <?php echo $tab == 'categories' ? 'active' : ''; ?>" href="?p=dashboard&tab=categories" data-bs-dismiss="offcanvas">
                    <i class="bi bi-tags me-2"></i> Categorias
                </a>
                <a class="nav-link py-3 <?php echo $tab == 'users' ? 'active' : ''; ?>" href="?p=dashboard&tab=users" data-bs-dismiss="offcanvas">
                    <i class="bi bi-people me-2"></i> Utilizadores
                </a>
            <?php endif; ?>

            <hr class="text-white-50 my-3">

            <a class="nav-link py-3" href="?p=produtos" data-bs-dismiss="offcanvas">
                <i class="bi bi-shop me-2"></i> Voltar à Loja
            </a>
        </nav>
    </div>
</div>
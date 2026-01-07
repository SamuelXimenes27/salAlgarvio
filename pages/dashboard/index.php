<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$is_user = isset($_SESSION['user_id']);
$tab = $_GET['tab'] ?? 'dashboard';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'shared/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 px-4 py-3">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <?php if ($tab == 'profile'): ?>
                        <h2 class="mb-1">Meu Perfil</h2>
                        <p class="text-muted mb-0">Gerencie suas informações pessoais</p>
                    <?php elseif ($tab == 'orders'): ?>
                        <h2 class="mb-1">Minhas Encomendas</h2>
                        <p class="text-muted mb-0">Veja o histórico das suas compras</p>
                    <?php else: ?>
                        <h2 class="mb-1">Dashboard</h2>
                        <p class="text-muted mb-0">
                            <?php echo $is_admin ? 'Painel de Administração' : 'Área Pessoal'; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="text-end">
                    <span class="text-muted">Olá, <strong><?php echo htmlspecialchars($_SESSION['user_nome'] ?? ''); ?></strong></span>
                    <div class="small text-muted"><?php echo date('d/m/Y H:i'); ?></div>
                </div>
            </div>

            <?php if ($tab == 'profile'): ?>
                <?php include 'user/profile.php'; ?>

            <?php elseif ($tab == 'orders'): ?>
                <?php include 'user/orders.php'; ?>

            <?php elseif ($tab == 'products' && $is_admin): ?>
                <?php include 'admin/products/list.php'; ?>

            <?php elseif ($tab == 'categories' && $is_admin): ?>
                <?php include 'admin/categories/list.php'; ?>

            <?php elseif ($tab == 'admin-orders' && $is_admin): ?>
                <?php include 'admin/orders/list.php'; ?>

            <?php elseif ($tab == 'users' && $is_admin): ?>
                <?php include 'admin/users/list.php'; ?>

            <?php else: ?>
                <?php if ($is_admin): ?>
                    <?php include 'admin/dashboard.php'; ?>
                <?php else: ?>
                    <?php include 'user/dashboard.php'; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'shared/modals.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/orders.js"></script>
<!DOCTYPE html>
<html lang="pt" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sal Algarvio - Produtos Regionais do Algarve</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap-custom.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="<?php echo $pagina == 'login' ? 'login-bg' : ''; ?>">
    <?php
    session_start();

    $pagina = isset($_GET['p']) ? $_GET['p'] : 'home';
    $paginas_validas = [
        'home',
        'produtos',
        'carrinho',
        'checkout',
        'order-confirmation',
        'login',
        'registo',
        'dashboard',
        'minhas-encomendas',
        'meu-perfil'
    ];

    if (!in_array($pagina, $paginas_validas)) {
        $pagina = 'home';
    }

    $paginas_protegidas = ['dashboard', 'minhas-encomendas', 'meu-perfil'];
    if (in_array($pagina, $paginas_protegidas) && !isset($_SESSION['user_id'])) {
        header('Location: index.php?p=login');
        exit;
    }

    if ($pagina === 'checkout' && !isset($_SESSION['user_id'])) {
        header('Location: index.php?p=login&redirect=checkout');
        exit;
    }
    ?>

    <?php include 'pages/header.php'; ?>

    <main class="container-fluid p-0">
        <div id="conteudo">
            <?php
            switch ($pagina) {
                case 'produtos':
                    include 'pages/products/index.php';
                    break;
                case 'carrinho':
                    include 'pages/shop_cart/index.php';
                    break;
                case 'checkout':
                    include 'pages/checkout/index.php';
                    break;
                case 'order-confirmation':
                    include 'pages/order_confirmation/index.php';
                    break;
                case 'login':
                    include 'pages/auth/index.php';
                    break;
                case 'dashboard':
                    include 'pages/dashboard/index.php';
                    break;
                case 'minhas-encomendas':
                    include 'pages/dashboard/orders.php';
                    break;
                case 'meu-perfil':
                    include 'pages/dashboard/profile.php';
                    break;
                case 'home':
                default:
                    include 'pages/home.php';
                    break;
            }
            ?>
        </div>
    </main>

    <?php if ($pagina != 'login'): ?>
        <?php include 'pages/footer.php'; ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/main.js"></script>
    <script src="js/header.js"></script>
    <script src="js/shop/categories.js"></script>

    <?php if ($pagina == 'produtos'): ?>
        <script src="js/shop/products.js"></script>
    <?php endif; ?>
</body>

</html>
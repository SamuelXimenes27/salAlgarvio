<?php
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id == 0) {
    header('Location: index.php');
    exit;
}
?>
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item active">Confirmação de Encomenda</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success display-1"></i>
                        </div>

                        <h1 class="mb-3">Encomenda Confirmada!</h1>
                        <p class="lead mb-4">Obrigado pela sua compra. A sua encomenda foi processada com sucesso.</p>

                        <div class="alert alert-success mb-4">
                            <h5 class="alert-heading">Número da Encomenda: <strong>SA-<?php echo date('Ymd'); ?>-<?php echo str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></strong></h5>
                            <p class="mb-0">Enviámos um email de confirmação com todos os detalhes.</p>
                        </div>

                        <div class="row text-start mb-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Próximos Passos:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Processamento da encomenda</li>
                                    <li class="mb-2"><i class="bi bi-clock text-warning me-2"></i> Preparação para envio (24h)</li>
                                    <li><i class="bi bi-truck text-primary me-2"></i> Entrega em 2-3 dias úteis</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Apoio ao Cliente:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-telephone me-2"></i> +351 289 123 456</li>
                                    <li><i class="bi bi-envelope me-2"></i> apoio@salalgarvio.pt</li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="index.php" class="btn btn-primary">
                                <i class="bi bi-house"></i> Voltar à Página Inicial
                            </a>
                            <a href="?p=produtos" class="btn btn-outline-primary">
                                <i class="bi bi-shop"></i> Continuar a Comprar
                            </a>
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                Pode consultar o estado da sua encomenda a qualquer momento através do email de confirmação.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
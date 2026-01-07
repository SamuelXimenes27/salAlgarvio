<?php require_once __DIR__ . '/../../../services/dashboard/admin_stats.php'; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white border-0 shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Encomendas</h6>
                        <h3 class="card-title"><?php echo $stats['total_encomendas'] ?? ''; ?></h3>
                    </div>
                    <i class="bi bi-cart-check fs-1 opacity-50"></i>
                </div>
                <small class="opacity-75">Hoje: <?php echo $stats['encomendas_hoje'] ?? ''; ?></small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-success text-white border-0 shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Faturado Previsto</h6>
                        <h3 class="card-title">€<?php echo $stats['total_faturado'] ?? ''; ?></h3>
                    </div>
                    <i class="bi bi-currency-euro fs-1 opacity-50"></i>
                </div>
                <small class="opacity-75">Valor total</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark border-0 shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-subtitle mb-2">Produtos</h6>
                        <h3 class="card-title"><?php echo $stats['total_produtos'] ?? ''; ?></h3>
                    </div>
                    <i class="bi bi-box fs-1 opacity-50"></i>
                </div>
                <small class="opacity-75"><?php echo $stats['stock_baixo'] ?? ''; ?> com stock baixo</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-info text-white border-0 shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-subtitle mb-2">Utilizadores</h6>
                        <h3 class="card-title"><?php echo $stats['total_utilizadores'] ?? ''; ?></h3>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
                <small class="opacity-75">Ativos: <?php echo $stats['utilizadores_ativos'] ?? ''; ?></small>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 border-0 shadow">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0">Últimas Encomendas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ultimas_encomendas as $encomenda): ?>
                        <tr>
                            <td><strong><?php echo $encomenda['numero_encomenda']  ?? ''; ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($encomenda['nome_cliente'] ?? ''); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($encomenda['email_cliente'] ?? ''); ?></small>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($encomenda['data_encomenda'] ?? '')); ?></td>
                            <td class="fw-bold">€<?php echo number_format($encomenda['total'], 2, ',', '.'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo match ($encomenda['estado']) {
                                                            'pendente' => 'warning',
                                                            'pago' => 'info',
                                                            'enviada' => 'primary',
                                                            'entregue' => 'success',
                                                            default => 'secondary'
                                                        }; ?>">
                                    <?php echo ucfirst($encomenda['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary btn-ver-detalhes"
                                    data-id="<?php echo (int)($encomenda['id'] ?? 0); ?>"
                                    title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <a href="?p=dashboard&tab=admin-orders" class="btn btn-outline-primary">Ver Todas</a>
    </div>
</div>

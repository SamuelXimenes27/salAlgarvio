<?php require_once __DIR__ . '/../../../services/dashboard/user_stats.php'; ?>
<section>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">Minhas Encomendas</h6>
                            <div class="d-flex align-items-baseline gap-2">
                                <h3 class="card-title text-primary mb-0"><?php echo $user_stats['total_encomendas'] ?? 0; ?></h3>
                            </div>
                            <small class="text-muted d-block mt-1">Última: <?php echo $user_stats['ultima_encomenda']  ?? 'Nenhuma'; ?></small>
                        </div>
                        <i class="bi bi-cart-check text-primary fs-1 opacity-50"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">Total Gasto Previsto</h6>
                            <h3 class="card-title text-success">€<?php echo $user_stats['total_gasto']  ?? ''; ?></h3>
                        </div>
                        <i class="bi bi-currency-euro text-success fs-1 opacity-50"></i>
                    </div>
                    <small class="text-muted">Em <?php echo $user_stats['total_encomendas']  ?? ''; ?> compras</small>
                </div>
            </div>
        </div>


    </div>

    <div class="card mb-4 border-0 shadow">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0">Minhas Últimas Encomendas</h5>
        </div>
        <div class="card-body">
            <?php if (empty($minhas_encomendas)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-cart-x text-muted fs-1 mb-3"></i>
                    <h5 class="text-muted">Ainda não fez nenhuma encomenda</h5>
                    <p class="text-muted">Explore nossa loja e descubra produtos incríveis!</p>
                    <a href="../../../index.php?p=produtos" class="btn btn-primary">Ir às Compras</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Número</th>
                                <th>Data</th>
                                <th>Itens</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($minhas_encomendas as $encomenda): ?>
                                <tr>
                                    <td><strong><?php echo $encomenda['numero_encomenda']; ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($encomenda['data_encomenda'])); ?></td>
                                    <td><?php echo $encomenda['total_itens']; ?> itens</td>
                                    <td class="fw-bold">€<?php echo number_format($encomenda['total'], 2, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo match ($encomenda['estado']) {
                                                                    'pendente' => 'warning',
                                                                    'pago' => 'info',
                                                                    'enviada' => 'primary',
                                                                    'entregue' => 'success',
                                                                    'cancelada' => 'danger',
                                                                    default => 'secondary'
                                                                }; ?>">
                                            <?php echo ucfirst($encomenda['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-ver-detalhes"
                                            data-id="<?php echo $encomenda['id']; ?>"
                                            data-bs-toggle="tooltip"
                                            title="Ver detalhes">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="?p=dashboard&tab=orders" class="btn btn-outline-primary">Ver Todas</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?p=login');
    exit;
}
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form id="filtroEncomendas" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Período</label>
                <select id="filterPeriodo" class="form-select">
                    <option value="all">Todos</option>
                    <option value="today">Hoje</option>
                    <option value="week">Esta semana</option>
                    <option value="month">Este mês</option>
                    <option value="year">Este ano</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select id="filterEstado" class="form-select">
                    <option value="all">Todos os estados</option>
                    <option value="pendente">Pendente</option>
                    <option value="pago">Pago</option>
                    <option value="enviada">Enviada</option>
                    <option value="entregue">Entregue</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Número/Referência</label>
                <input type="text" id="filterSearch" class="form-control"
                    placeholder="Número da encomenda...">
            </div>

            <div class="col-md-2">
                <div id="filterLoading" class="spinner-border spinner-border-sm d-none" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div id="tabelaEncomendas" class="table-responsive">
            <div class="text-center py-5">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </div>
    </div>

    <div id="paginacao" class="card-footer border-0 bg-white">
    </div>
</div>

<div class="mt-4">
    <div class="row g-3">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title mb-3"><i class="bi bi-info-circle me-2"></i>Informações Importantes</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Encomendas pendentes devem ser pagas em até 48h</li>
                        <li class="mb-2"><i class="bi bi-clock text-warning me-2"></i>Encomendas pagas são processadas em 24h úteis</li>
                        <li class="mb-2"><i class="bi bi-truck text-primary me-2"></i>Pode acompanhar o envio pelo número de rastreio</li>
                        <li><i class="bi bi-chat-dots text-info me-2"></i>Problemas? Contacte o suporte</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/user/orders.js"></script>

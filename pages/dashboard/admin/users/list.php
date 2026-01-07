<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php?p=login');
    exit;
}
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestão de Utilizadores</h5>
            <button type="button" class="btn btn-primary btn-sm" id="btnNovoUtilizador">
                <i class="bi bi-plus-circle me-1"></i> Novo Utilizador
            </button>
        </div>
    </div>
    <div class="card-body">
        <form id="filtrosUtilizadores" class="row g-3 align-items-end mb-4">
            <div class="col-md-5">
                <label class="form-label">Pesquisar</label>
                <input type="text" id="filterPesquisaUtilizador" class="form-control" placeholder="Nome, email ou username...">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tipo</label>
                <select id="filterTipoUtilizador" class="form-select">
                    <option value="all">Todos</option>
                    <option value="cliente">Clientes</option>
                    <option value="admin">Administradores</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select id="filterEstadoUtilizador" class="form-select">
                    <option value="all">Todos</option>
                    <option value="ativo">Ativos</option>
                    <option value="inativo">Inativos</option>
                </select>
            </div>

            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-outline-secondary" id="btnLimparFiltrosUtilizador">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>

            <div class="col-md-12">
                <div id="filterLoadingUtilizador" class="spinner-border spinner-border-sm d-none" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div id="tabelaUtilizadores" class="table-responsive">
            <div class="text-center py-5">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </div>
    </div>

    <div id="paginacaoUtilizador" class="card-footer border-0 bg-white">
    </div>
</div>

<div class="modal fade" id="modalConfirmDeleteUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="confirmDeleteUserId" value="">
                <p>Tem a certeza que deseja excluir o utilizador <strong id="confirmDeleteUserName"></strong>?</p>
                <p class="text-muted small">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDeleteUser">Excluir</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUtilizador" tabindex="-1" aria-labelledby="modalUtilizadorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUtilizadorLabel">Novo Utilizador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="userId" value="">

                <div class="mb-3">
                    <label for="userNome" class="form-label">Nome *</label>
                    <input type="text" class="form-control" id="userNome" placeholder="Nome completo" required>
                    <small id="userNomeError" class="text-danger d-none"></small>
                </div>

                <div class="mb-3">
                    <label for="userEmail" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="userEmail" placeholder="email@exemplo.com" required>
                    <small id="userEmailError" class="text-danger d-none"></small>
                </div>

                <div class="mb-3">
                    <label for="userUsername" class="form-label">Username *</label>
                    <input type="text" class="form-control" id="userUsername" placeholder="username" required>
                    <small id="userUsernameError" class="text-danger d-none"></small>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="userTipo" class="form-label">Tipo</label>
                        <select class="form-select" id="userTipo">
                            <option value="cliente">Cliente</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="userTelefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="userTelefone" placeholder="Opcional">
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label for="userPassword" class="form-label">Password <span class="text-muted" id="passwordHelper">(obrigatória)</span></label>
                        <input type="password" class="form-control" id="userPassword" placeholder="••••••">
                    </div>
                    <div class="col-md-6">
                        <label for="userPasswordConfirm" class="form-label">Confirmar Password</label>
                        <input type="password" class="form-control" id="userPasswordConfirm" placeholder="••••••">
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="userAtivo" checked>
                    <label class="form-check-label" for="userAtivo">
                        Utilizador ativo
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSalvarUtilizador">Salvar</button>
            </div>
        </div>
    </div>
</div>

<script src="js/admin/users.js"></script>


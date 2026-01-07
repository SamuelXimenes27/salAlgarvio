<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php?p=login');
    exit;
}
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestão de Categorias</h5>
            <button type="button" class="btn btn-primary btn-sm" id="btnNovaCategoria">
                <i class="bi bi-plus-circle me-1"></i> Nova Categoria
            </button>
        </div>
    </div>
    <div class="card-body">
        <form id="filtrosCategorias" class="row g-3 align-items-end mb-4">
            <div class="col-md-6">
                <label class="form-label">Pesquisar</label>
                <input type="text" id="filterPesquisaCategoria" class="form-control" placeholder="Nome ou descrição...">
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="filterStatusCategoria" class="form-select">
                    <option value="all">Todas</option>
                    <option value="ativa">Ativa</option>
                    <option value="inativa">Inativa</option>
                </select>
            </div>

            <div class="col-md-3 text-end">
                <button type="button" class="btn btn-outline-secondary" id="btnLimparFiltrosCategoria">
                    <i class="bi bi-x-circle me-1"></i> Limpar Filtros
                </button>
            </div>

            <div class="col-md-12">
                <div id="filterLoadingCategoria" class="spinner-border spinner-border-sm d-none" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div id="tabelaCategorias" class="table-responsive">
            <div class="text-center py-5">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        </div>
    </div>

    <div id="paginacaoCategoria" class="card-footer border-0 bg-white">
    </div>
</div>

<div class="modal fade" id="modalConfirmDeleteCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="confirmDeleteCategoryId" value="">
                <p>Tem a certeza que deseja deletar a categoria <strong id="confirmDeleteCategoryName"></strong>?</p>
                <p class="text-muted small">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDeleteCategory">Deletar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="modalCategoriaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCategoriaLabel">Nova Categoria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="categId" value="">

                <div class="mb-3">
                    <label for="categNome" class="form-label">Nome *</label>
                    <input type="text" class="form-control" id="categNome" placeholder="Nome da categoria" required>
                    <small id="categNomeError" class="text-danger d-none"></small>
                </div>

                <div class="mb-3">
                    <label for="categDescricao" class="form-label">Descrição</label>
                    <textarea class="form-control" id="categDescricao" rows="3" placeholder="Descrição da categoria..."></textarea>
                </div>

                <div class="mb-3">
                    <label for="categImagem" class="form-label">URL da Imagem</label>
                    <input type="text" class="form-control" id="categImagem" placeholder="https://exemplo.com/imagem.jpg">
                </div>

                <div class="mb-3">
                    <label for="categOrdem" class="form-label">Ordem</label>
                    <input type="number" class="form-control" id="categOrdem" placeholder="0" value="0">
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="categAtiva" checked>
                    <label class="form-check-label" for="categAtiva">
                        Categoria ativa
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSalvarCategoria">Salvar</button>
            </div>
        </div>
    </div>
</div>

<script src="js/admin/categories.js"></script>

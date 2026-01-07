<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php?p=login');
    exit;
}
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Gestão de Produtos</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAdicionarProduto">
            <i class="bi bi-plus-circle me-2"></i> Novo Produto
        </button>
    </div>
    <div class="card-body">
        <form id="filtrosProdutos" class="row g-3 align-items-end mb-4">
            <div class="col-md-4">
                <label class="form-label">Pesquisar</label>
                <input type="text" id="filterPesquisa" class="form-control" placeholder="Nome ou código do produto...">
            </div>

            <div class="col-md-3">
                <label class="form-label">Categoria</label>
                <select id="filterCategoria" class="form-select">
                    <option value="all">Todas as categorias</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Stock</label>
                <select id="filterStock" class="form-select">
                    <option value="all">Todos</option>
                    <option value="disponivel">Disponível</option>
                    <option value="baixo">Stock Baixo</option>
                    <option value="esgotado">Esgotado</option>
                </select>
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
        <div id="tabelaProdutos" class="table-responsive">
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

<div class="modal fade" id="modalAdicionarEstoque" tabindex="-1" aria-labelledby="modalAdicionarEstoqueLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAdicionarEstoqueLabel">Adicionar Estoque</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="estoqueIdProduto" value="">
                <p>Produto: <strong id="estoqueNomeProduto"></strong></p>
                <p>Estoque atual: <strong id="estoqueAtual"></strong></p>
                <div class="mb-3">
                    <label class="form-label">Quantidade a adicionar *</label>
                    <input type="number" class="form-control" id="estoqueQuantidade" min="1" value="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnConfirmarEstoque">Adicionar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfirmDeleteProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="confirmDeleteProductId" value="">
                <p>Tem a certeza que deseja deletar o produto <strong id="confirmDeleteProductName"></strong>?</p>
                <p class="text-muted small">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDeleteProduct">Deletar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAdicionarProduto" tabindex="-1" aria-labelledby="modalAdicionarProdutoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAdicionarProdutoLabel">Novo Produto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formProduto">
                    <input type="hidden" id="produtoId" value="">

                    <div class="mb-3">
                        <label class="form-label">Nome do Produto *</label>
                        <input type="text" class="form-control" id="produtoNome" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição Curta</label>
                        <input type="text" class="form-control" id="produtoDescricaoCurta" maxlength="200" placeholder="Breve descrição do produto">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição Completa</label>
                        <textarea class="form-control" id="produtoDescricaoLonga" rows="3" placeholder="Descrição detalhada do produto"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoria *</label>
                        <select class="form-select" id="produtoCategoria" required>
                            <option value="">Selecionar categoria</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Preço (€) *</label>
                            <input type="number" class="form-control" id="produtoPreco" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Preço Promocional (€)</label>
                            <input type="number" class="form-control" id="produtoPrecoPromocional" step="0.01" placeholder="Opcional">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Quantidade *</label>
                            <input type="number" class="form-control" id="produtoQuantidade" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Qtd. Mínima</label>
                            <input type="number" class="form-control" id="produtoQuantidadeMinima" value="5" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Peso (g)</label>
                            <input type="number" class="form-control" id="produtoPeso" step="0.01" placeholder="Gramas">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label class="form-label">Unidade de Medida</label>
                            <select class="form-select" id="produtoUnidadeMedida">
                                <option value="unidade">Unidade</option>
                                <option value="kg">Quilograma (kg)</option>
                                <option value="g">Grama (g)</option>
                                <option value="l">Litro (l)</option>
                                <option value="ml">Mililitro (ml)</option>
                                <option value="pacote">Pacote</option>
                                <option value="caixa">Caixa</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="produtoDisponivel" checked>
                            <label class="form-check-label" for="produtoDisponivel">Disponível</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="produtoDestaque">
                            <label class="form-check-label" for="produtoDestaque">Destaque</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="produtoMaisVendido">
                            <label class="form-check-label" for="produtoMaisVendido">Mais Vendido</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSalvarProduto">Salvar Produto</button>
            </div>
        </div>
    </div>
</div>

<script src="js/admin/products.js"></script>

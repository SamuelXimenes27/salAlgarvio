<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php?p=login');
    exit;
}
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0">Gestão de Encomendas</h5>
    </div>
    <div class="card-body">
        <form id="filtrosEncomendas" class="row g-3 align-items-end mb-4">
            <div class="col-md-3">
                <label class="form-label">Pesquisar</label>
                <input type="text" id="filterPesquisaOrder" class="form-control" placeholder="Nº encomenda ou cliente...">
            </div>

            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select id="filterEstadoOrder" class="form-select">
                    <option value="all">Todos</option>
                    <option value="pendente">Pendente</option>
                    <option value="pago">Pago</option>
                    <option value="enviada">Enviada</option>
                    <option value="entregue">Entregue</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Período</label>
                <select id="filterPeriodoOrder" class="form-select">
                    <option value="all">Todos</option>
                    <option value="today">Hoje</option>
                    <option value="week">Esta Semana</option>
                    <option value="month">Este Mês</option>
                    <option value="year">Este Ano</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Pagamento</label>
                <select id="filterPagamentoOrder" class="form-select">
                    <option value="all">Todos</option>
                    <option value="confirmado">Confirmado</option>
                    <option value="pendente">Pendente</option>
                </select>
            </div>

            <div class="col-md-3 text-end">
                <button type="button" class="btn btn-outline-secondary" id="btnLimparFiltros">
                    <i class="bi bi-x-circle me-1"></i> Limpar Filtros
                </button>
            </div>

            <div class="col-md-12">
                <div id="filterLoadingOrders" class="spinner-border spinner-border-sm d-none" role="status">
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

    <div id="paginacaoOrders" class="card-footer border-0 bg-white">
    </div>
</div>

<div class="modal fade" id="modalAlterarEstado" tabindex="-1" aria-labelledby="modalAlterarEstadoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAlterarEstadoLabel">Alterar Estado da Encomenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="estadoIdEncomenda" value="">
                <p>Encomenda: <strong id="estadoNumeroEncomenda"></strong></p>
                <p>Cliente: <strong id="estadoNomeCliente"></strong></p>
                <p>Estado atual: <strong id="estadoAtual"></strong></p>

                <div class="mb-3 mt-3">
                    <label class="form-label">Novo Estado *</label>
                    <select class="form-select" id="estadoNovoEstado" required>
                        <option value="">Selecionar estado</option>
                        <option value="pendente">Pendente</option>
                        <option value="pago">Pago</option>
                        <option value="enviada">Enviada</option>
                        <option value="entregue">Entregue</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observações (opcional)</label>
                    <textarea class="form-control" id="estadoObservacoes" rows="3" placeholder="Adicione informações sobre a alteração..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnConfirmarEstado">Alterar Estado</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetalhesEncomenda" tabindex="-1" aria-labelledby="modalDetalhesEncomendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetalhesEncomendaLabel">Detalhes da Encomenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nº Encomenda:</strong> <span id="detalhesNumeroEncomenda"></span></p>
                        <p class="mb-2"><strong>Cliente:</strong> <span id="detalhesNomeCliente"></span></p>
                        <p class="mb-2"><strong>Email:</strong> <span id="detalhesEmail"></span></p>
                        <p class="mb-2"><strong>Telefone:</strong> <span id="detalhesTelefone"></span></p>
                        <p class="mb-0"><strong>Data Encomenda:</strong> <span id="detalhesDataEncomenda"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Estado:</strong> <span id="detalhesEstado"></span></p>
                        <p class="mb-2"><strong>Pagamento:</strong> <span id="detalhesPagamento"></span></p>
                        <p class="mb-2"><strong>Método Pagamento:</strong> <span id="detalhesMetodoPagamento"></span></p>
                        <p class="mb-2"><strong>Referência:</strong> <span id="detalhesReferenciaPagamento"></span></p>
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Endereço de Entrega</h6>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Morada:</strong></p>
                        <p class="mb-2"><span id="detalhesMorada"></span></p>
                        <p class="mb-0"><strong>NIF:</strong> <span id="detalhesNIF"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Cidade:</strong> <span id="detalhesCidade"></span></p>
                        <p class="mb-1"><strong>Código Postal:</strong> <span id="detalhesCodigoPostal"></span></p>
                        <p class="mb-0"><strong>Método Envio:</strong> <span id="detalhesMetodoEnvio"></span> (€<span id="detalhesCustoEnvio"></span>)</p>
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Produtos Encomendados</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produto</th>
                                <th class="text-end">Quantidade</th>
                                <th class="text-end">Preço Unit.</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="detalhesProdutosBody">
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-md-6 offset-md-6">
                        <div class="row mb-2">
                            <div class="col-6"><strong>Subtotal:</strong></div>
                            <div class="col-6 text-end"><span id="detalhesSubtotal"></span></div>
                        </div>
                        <div class="row mb-3 pb-3 border-bottom">
                            <div class="col-6"><strong>IVA:</strong></div>
                            <div class="col-6 text-end"><span id="detalhesIVA"></span></div>
                        </div>
                        <div class="row">
                            <div class="col-6"><strong class="fs-5">Total:</strong></div>
                            <div class="col-6 text-end"><strong class="fs-5"><span id="detalhesTotal"></span></strong></div>
                        </div>
                    </div>
                </div>

                <div id="observacoesSection" style="display: none;">
                    <hr>
                    <h6>Observações</h6>
                    <p id="detalhesObservacoes" class="text-muted"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script src="js/admin/orders.js"></script>

<div class="modal fade" id="modalEncomendaDetalhes" tabindex="-1" aria-labelledby="modalEncomendaDetalhesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEncomendaDetalhesLabel">Detalhes da Encomenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-encomenda-content">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPagamentoEncomenda" tabindex="-1" aria-labelledby="modalPagamentoEncomendaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPagamentoEncomendaLabel">Confirmar Pagamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-credit-card text-success" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Confirmação de Pagamento</h6>
                <p class="text-center text-muted mb-4">
                    Você está prestes a confirmar o pagamento da encomenda <strong id="pagamento-numero"></strong>.
                </p>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <small class="text-muted d-block">Valor Total</small>
                            <strong class="text-success fs-5" id="pagamento-valor"></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <small class="text-muted d-block">Método</small>
                            <strong class="fs-6">Cartão de Crédito</strong>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <small>Ao confirmar, o status da encomenda será alterado para "Pago" e não poderá ser cancelada.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btn-confirmar-pagamento">
                    <i class="bi bi-check-circle me-2"></i>Confirmar Pagamento
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCancelamentoEncomenda" tabindex="-1" aria-labelledby="modalCancelamentoEncomendaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger-subtle">
                <h5 class="modal-title" id="modalCancelamentoEncomendaLabel">Cancelar Encomenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Confirmar Cancelamento</h6>
                <p class="text-center text-muted mb-4">
                    Tem certeza que deseja cancelar a encomenda <strong id="cancelamento-numero"></strong>?
                </p>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    <small><strong>Atenção:</strong> Esta ação é irreversível. A encomenda será marcada como cancelada e não poderá ser recuperada.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Manter Encomenda</button>
                <button type="button" class="btn btn-danger" id="btn-confirmar-cancelamento">
                    <i class="bi bi-x-circle me-2"></i>Cancelar Encomenda
                </button>
            </div>
        </div>
    </div>
</div>
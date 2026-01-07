$(document).ready(function () {
    $(document).on('click', '.btn-cancelar-encomenda', function () {
        const id = $(this).data('id');
        const numero = $(this).data('numero');

        $('#cancelamento-numero').text(numero);

        $('#btn-confirmar-cancelamento').data('id', id);

        $('#modalCancelamentoEncomenda').modal('show');
    });

    $('#btn-confirmar-cancelamento').click(function () {
        const id = $(this).data('id');

        $(this).prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Processando...');

        $.ajax({
            url: '/sal_algarvio/services/dashboard/cancel_order.php',
            method: 'POST',
            data: {
                id: id
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#modalCancelamentoEncomenda').modal('hide');


                    location.reload();
                } else {
                    $('#btn-confirmar-cancelamento').prop('disabled', false).html('<i class="bi bi-x-circle me-2"></i>Cancelar Encomenda');
                }
            },
            error: function (xhr, status, error) {
                $('#btn-confirmar-cancelamento').prop('disabled', false).html('<i class="bi bi-x-circle me-2"></i>Cancelar Encomenda');
            }
        });
    });

    $(document).on('click', '.btn-pagar-encomenda', function () {
        const id = $(this).data('id');
        const numero = $(this).data('numero');
        const total = $(this).data('total');

        $('#pagamento-numero').text(numero);
        $('#pagamento-valor').text('€' + parseFloat(total).toFixed(2));

        $('#btn-confirmar-pagamento').data('id', id);

        $('#modalPagamentoEncomenda').modal('show');
    });

    $('#btn-confirmar-pagamento').click(function () {
        const id = $(this).data('id');

        $(this).prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Processando...');

        $.ajax({
            url: '/sal_algarvio/services/dashboard/process_payment.php',
            method: 'POST',
            data: {
                id: id
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('#modalPagamentoEncomenda').modal('hide');


                    location.reload();
                } else {
                    $('#btn-confirmar-pagamento').prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Confirmar Pagamento');
                }
            },
            error: function (xhr, status, error) {
                console.error('Erro AJAX:', error);
                $('#btn-confirmar-pagamento').prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Confirmar Pagamento');
            }
        });
    });

    $(document).on('click', '.btn-ver-detalhes', function () {
        const id = $(this).data('id');

        $('#modalEncomendaDetalhes').modal('show');

        $.ajax({
            url: '/sal_algarvio/services/dashboard/orders/get_order_details.php',
            method: 'GET',
            data: {
                id: id
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    const encomenda = response.encomenda;
                    const produtos = response.produtos;
                    let html = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6><strong>Informações da Encomenda</strong></h6>
                                <p><strong>Número:</strong> ${encomenda.numero_encomenda}</p>
                                <p><strong>Data:</strong> ${new Date(encomenda.data_encomenda).toLocaleDateString('pt-PT')}</p>
                                <p><strong>Estado:</strong> <span class="badge bg-${getEstadoBadge(encomenda.estado)}">${encomenda.estado}</span></p>
                                <p><strong>Total:</strong> €${encomenda.total}</p>
                            </div>
                            <div class="col-md-6">
                                <h6><strong>Informações de Entrega</strong></h6>
                                <p><strong>Nome:</strong> ${encomenda.nome ?? 'Não informado'}</p>
                                <p><strong>Email:</strong> ${encomenda.email ?? 'Não informado'}</p>
                                <p><strong>Telefone:</strong> ${encomenda.telefone ?? 'Não informado'}</p>
                                <p><strong>Morada:</strong> ${encomenda.morada ?? 'Não informada'}</p>
                                <p><strong>Código Postal:</strong> ${encomenda.cod_postal ?? 'Não informado'}</p>
                                <p><strong>Localidade:</strong> ${encomenda.localidade ?? 'Não informada'}</p>
                            </div>
                        </div>
                        <hr>
                        <h6>Produtos</h6>`;

                    if (produtos.length > 0) {
                        html += `
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Quantidade</th>
                                        <th>Preço Unitário</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>`;

                        produtos.forEach(produto => {
                            html += `
                                    <tr>
                                        <td>${produto.nome_produto}</td>
                                        <td>${produto.quantidade}</td>
                                        <td>€${produto.preco_unitario}</td>
                                        <td>€${produto.preco_total}</td>
                                    </tr>`;
                        });

                        html += `
                                </tbody>
                            </table>
                        </div>`;
                    } else {
                        html += `<p class="text-muted">Nenhum produto encontrado para esta encomenda.</p>`;
                    }

                    $('#modal-encomenda-content').html(html);
                } else {
                    $('#modal-encomenda-content').html('<div class="alert alert-danger">Erro ao carregar detalhes da encomenda.</div>');
                }
            },
            error: function (xhr, status, error) {
                $('#modal-encomenda-content').html('<div class="alert alert-danger">Erro ao carregar detalhes da encomenda.</div>');
            }
        });
    });
});

function getEstadoBadge(estado) {
    switch (estado.toLowerCase()) {
        case 'pendente': return 'warning';
        case 'pago': return 'info';
        case 'enviada': return 'primary';
        case 'entregue': return 'success';
        case 'cancelada': return 'danger';
        default: return 'secondary';
    }
}

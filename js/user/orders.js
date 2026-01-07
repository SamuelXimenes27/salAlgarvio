$(document).ready(function () {
    let filterTimeout;

    function renderTable(data) {
        let html = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Número</th>
                        <th>Data</th>
                        <th>Itens</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Ações</th>
                    </tr>
                </thead>
                <tbody>
        `;

        if (data.length === 0) {
            html = `
                <div class="text-center py-5">
                    <i class="bi bi-cart-x text-muted fs-1 mb-3"></i>
                    <h5 class="text-muted">Nenhuma encomenda encontrada</h5>
                    <p class="text-muted mb-4">Tente outros termos de busca</p>
                    <a href="index.php?p=produtos" class="btn btn-primary">
                        <i class="bi bi-shop me-2"></i> Explorar Produtos
                    </a>
                </div>
            `;
        } else {
            data.forEach(function (encomenda) {
                const dataFormatada = new Date(encomenda.data_encomenda).toLocaleDateString('pt-PT');
                const horaFormatada = new Date(encomenda.data_encomenda).toLocaleTimeString('pt-PT', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                let estadoBg = 'secondary';
                switch (encomenda.estado) {
                    case 'pendente':
                        estadoBg = 'warning';
                        break;
                    case 'pago':
                        estadoBg = 'info';
                        break;
                    case 'enviada':
                        estadoBg = 'primary';
                        break;
                    case 'entregue':
                        estadoBg = 'success';
                        break;
                    case 'cancelada':
                        estadoBg = 'danger';
                        break;
                }

                let botoesAcoes = `
                    <div class="btn-group" role="group">
                        <button type="button"
                            class="btn btn-sm btn-outline-primary btn-ver-detalhes"
                            data-id="${encomenda.id}"
                            data-bs-toggle="tooltip"
                            title="Ver detalhes">
                            <i class="bi bi-eye"></i>
                        </button>
                `;

                if (encomenda.estado === 'pendente') {
                    botoesAcoes += `
                        <button type="button"
                            class="btn btn-sm btn-outline-success btn-pagar-encomenda"
                            data-id="${encomenda.id}"
                            data-numero="${encomenda.numero_encomenda}"
                            data-total="${encomenda.total}"
                            data-bs-toggle="tooltip"
                            title="Pagar encomenda">
                            <i class="bi bi-credit-card"></i>
                        </button>
                        <button type="button"
                            class="btn btn-sm btn-outline-danger btn-cancelar-encomenda"
                            data-id="${encomenda.id}"
                            data-numero="${encomenda.numero_encomenda}"
                            data-bs-toggle="tooltip"
                            title="Cancelar encomenda">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    `;
                }

                botoesAcoes += '</div>';

                const envioInfo = encomenda.custo_envio > 0 ?
                    `<small class="text-muted">+ €${parseFloat(encomenda.custo_envio).toFixed(2).replace('.', ',')} envio</small>` :
                    '';

                html += `
                    <tr>
                        <td class="ps-4">
                            <div>
                                <strong class="d-block">${encomenda.numero_encomenda}</strong>
                                <small class="text-muted">Ref: #${String(encomenda.id).padStart(6, '0')}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <div>${dataFormatada}</div>
                                <small class="text-muted">${horaFormatada}</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark me-2">${encomenda.total_itens}</span>
                                <span class="small">itens</span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary">€${parseFloat(encomenda.total).toFixed(2).replace('.', ',')}</div>
                            ${envioInfo}
                        </td>
                        <td>
                            <span class="badge bg-${estadoBg}">${encomenda.estado.charAt(0).toUpperCase() + encomenda.estado.slice(1)}</span>
                        </td>
                        <td class="text-end pe-4">
                            ${botoesAcoes}
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;
        }

        $('#tabelaEncomendas').html(html);

        $('[data-bs-toggle="tooltip"]').each(function () {
            new bootstrap.Tooltip(this);
        });


    }

    function renderPaginacao(totalPaginas, paginaAtual) {
        if (!totalPaginas || totalPaginas <= 1) {
            $('#paginacao').html('');
            return;
        }

        paginaAtual = Math.max(1, Math.min(paginaAtual, totalPaginas));

        const start = Math.max(1, paginaAtual - 2);
        const end = Math.min(totalPaginas, paginaAtual + 2);

        let html = `
            <nav aria-label="Paginação de encomendas">
                <ul class="pagination justify-content-center mb-0">
        `;

        html += `
            <li class="page-item ${paginaAtual === 1 ? 'disabled' : ''}">
                <a href="#" class="page-link btn-pagina" data-pagina="${paginaAtual - 1}">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        `;

        html += `
            <li class="page-item ${paginaAtual === 1 ? 'active' : ''}">
                <a href="#" class="page-link btn-pagina" data-pagina="1">1</a>
            </li>
        `;

        if (start > 2) {
            html += `
                <li class="page-item disabled"><span class="page-link">...</span></li>
            `;
        }

        for (let i = start; i <= end; i++) {
            if (i !== 1 && i !== totalPaginas) {
                html += `
                    <li class="page-item ${i === paginaAtual ? 'active' : ''}">
                        <a href="#" class="page-link btn-pagina" data-pagina="${i}">${i}</a>
                    </li>
                `;
            }
        }

        if (end < totalPaginas - 1) {
            html += `
                <li class="page-item disabled"><span class="page-link">...</span></li>
            `;
        }

        if (totalPaginas > 1) {
            html += `
                <li class="page-item ${paginaAtual === totalPaginas ? 'active' : ''}">
                    <a href="#" class="page-link btn-pagina" data-pagina="${totalPaginas}">${totalPaginas}</a>
                </li>
            `;
        }

        html += `
            <li class="page-item ${paginaAtual === totalPaginas ? 'disabled' : ''}">
                <a href="#" class="page-link btn-pagina" data-pagina="${paginaAtual + 1}">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `;

        html += `
                </ul>
            </nav>
        `;

        $('#paginacao').html(html);

        $('.btn-pagina').on('click', function (e) {
            e.preventDefault();
            const pagina = parseInt($(this).data('pagina'), 10);
            if (!isNaN(pagina)) {
                const destino = Math.max(1, Math.min(pagina, totalPaginas));
                if (destino !== paginaAtual) {
                    aplicarFiltros(destino);
                }
            }
        });
    }

    function aplicarFiltros(pagina = 1) {
        const periodo = $('#filterPeriodo').val();
        const estado = $('#filterEstado').val();
        const search = $('#filterSearch').val();

        $('#filterLoading').removeClass('d-none');

        $.ajax({
            url: '/sal_algarvio/services/dashboard/orders/get_orders_filtered.php',
            type: 'GET',
            data: {
                periodo: periodo,
                estado: estado,
                search: search,
                page: pagina
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    renderTable(response.data);
                    renderPaginacao(response.total_paginas, response.pagina_atual);
                } else {
                    $('#tabelaEncomendas').html(`<div class="alert alert-danger">Erro ao carregar encomendas</div>`);
                }
            },
            error: function () {
                $('#tabelaEncomendas').html(`<div class="alert alert-danger">Erro na requisição</div>`);
            },
            complete: function () {
                $('#filterLoading').addClass('d-none');
            }
        });
    }

    $('#filterPeriodo, #filterEstado').on('change', function () {
        clearTimeout(filterTimeout);
        aplicarFiltros(1);
    });

    $('#filterSearch').on('input', function () {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function () {
            aplicarFiltros(1);
        }, 500);
    });

    aplicarFiltros(1);
});


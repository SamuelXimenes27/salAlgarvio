document.addEventListener('DOMContentLoaded', function () {
    let paginaAtual = 1;

    carregarEncomendasInterno();

    document.getElementById('filterPesquisaOrder').addEventListener('input', debounce(function () {
        carregarEncomendasInterno(1);
    }, 500));
    document.getElementById('filterEstadoOrder').addEventListener('change', function () {
        carregarEncomendasInterno(1);
    });
    document.getElementById('filterPeriodoOrder').addEventListener('change', function () {
        carregarEncomendasInterno(1);
    });
    document.getElementById('filterPagamentoOrder').addEventListener('change', function () {
        carregarEncomendasInterno(1);
    });

    document.getElementById('btnLimparFiltros').addEventListener('click', function () {
        document.getElementById('filterPesquisaOrder').value = '';
        document.getElementById('filterEstadoOrder').value = 'all';
        document.getElementById('filterPeriodoOrder').value = 'all';
        document.getElementById('filterPagamentoOrder').value = 'all';
        carregarEncomendasInterno(1);
    });

    document.getElementById('btnConfirmarEstado').addEventListener('click', alterarEstado);

    function carregarEncomendasInterno(pagina = 1) {
        paginaAtual = pagina;
        const pesquisa = document.getElementById('filterPesquisaOrder').value;
        const estado = document.getElementById('filterEstadoOrder').value;
        const periodo = document.getElementById('filterPeriodoOrder').value;
        const pagamento = document.getElementById('filterPagamentoOrder').value;

        document.getElementById('filterLoadingOrders').classList.remove('d-none');

        const params = new URLSearchParams({
            pesquisa: pesquisa,
            estado: estado,
            periodo: periodo,
            pagamento: pagamento,
            pagina: pagina
        });
        fetch(`/sal_algarvio/services/dashboard/orders/get_all_orders.php?${params}`)
            .then(response => response.json())
            .then(data => {

                if (data.success) {
                    renderizarTabela(data.data);
                    renderizarPaginacao(data);
                } else {
                    console.log(data.error);
                    mostrarErro('Erro ao carregar encomendas');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            })
            .finally(() => {
                document.getElementById('filterLoadingOrders').classList.add('d-none');
            });
    }

    function renderizarTabela(encomendas) {
        const container = document.getElementById('tabelaEncomendas');

        if (encomendas.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info m-3 mb-0">
                    Nenhuma encomenda encontrada com os filtros selecionados.
                </div>
            `;
            return;
        }

        let html = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nº Encomenda</th>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Total</th>
                        <th>Itens</th>
                        <th>Estado</th>
                        <th>Pagamento</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
        `;

        encomendas.forEach(encomenda => {
            const estadoBadge = getEstadoBadge(encomenda.estado);
            const pagamentoBadge = encomenda.pagamento_confirmado == 1
                ? '<span class="badge bg-success">Confirmado</span>'
                : '<span class="badge bg-warning text-dark">Pendente</span>';
            const dataFormatada = formatarData(encomenda.data_encomenda);

            html += `
                <tr>
                    <td><strong>${escapeHtml(encomenda.numero_encomenda)}</strong></td>
                    <td>
                        ${escapeHtml(encomenda.nome_cliente)}<br>
                        <small class="text-muted">${escapeHtml(encomenda.email)}</small>
                    </td>
                    <td>${dataFormatada}</td>
                    <td><strong>€${parseFloat(encomenda.total).toFixed(2)}</strong></td>
                    <td><span class="badge bg-secondary">${encomenda.total_itens}</span></td>
                    <td>${estadoBadge}</td>
                    <td>${pagamentoBadge}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="verDetalhesEncomenda(${encomenda.id})" title="Ver Detalhes">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="abrirModalEstado(${encomenda.id}, '${escapeHtml(encomenda.numero_encomenda)}', '${escapeHtml(encomenda.nome_cliente)}', '${encomenda.estado}')" title="Alterar Estado">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += `
                </tbody>
            </table>
        `;

        container.innerHTML = html;
    }

    function renderizarPaginacao(data) {
        const container = document.getElementById('paginacaoOrders');
        const { pagina_atual, total_paginas } = data;

        if (total_paginas <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '<nav aria-label="Paginação"><ul class="pagination justify-content-center mb-0">';

        if (pagina_atual > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarEncomendaPagina(${pagina_atual - 1})">Anterior</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Anterior</span></li>';
        }

        const janela = 2;
        let inicio = Math.max(1, pagina_atual - janela);
        let fim = Math.min(total_paginas, pagina_atual + janela);

        if (inicio > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarEncomendaPagina(1)">1</a></li>`;
            if (inicio > 2) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for (let i = inicio; i <= fim; i++) {
            if (i === pagina_atual) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarEncomendaPagina(${i})">${i}</a></li>`;
            }
        }

        if (fim < total_paginas) {
            if (fim < total_paginas - 1) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarEncomendaPagina(${total_paginas})">${total_paginas}</a></li>`;
        }

        if (pagina_atual < total_paginas) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarEncomendaPagina(${pagina_atual + 1})">Próximo</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Próximo</span></li>';
        }

        html += '</ul></nav>';
        container.innerHTML = html;
    }

    function getEstadoBadge(estado) {
        const badges = {
            'pendente': '<span class="badge bg-warning text-dark">Pendente</span>',
            'pago': '<span class="badge bg-info">Pago</span>',
            'enviada': '<span class="badge bg-primary">Enviada</span>',
            'entregue': '<span class="badge bg-success">Entregue</span>',
            'cancelada': '<span class="badge bg-danger">Cancelada</span>'
        };
        return badges[estado] || '<span class="badge bg-secondary">Desconhecido</span>';
    }

    window.verDetalhesEncomenda = function (idEncomenda) {
        const btnDetalhes = document.querySelector(`[data-id-encomenda="${idEncomenda}"]`);
        if (btnDetalhes) {
            btnDetalhes.click();
        } else {
            carregarDetalhesEncomenda(idEncomenda);
        }
    };

    window.abrirModalEstado = function (idEncomenda, numeroEncomenda, nomeCliente, estadoAtual) {
        document.getElementById('estadoIdEncomenda').value = idEncomenda;
        document.getElementById('estadoNumeroEncomenda').textContent = numeroEncomenda;
        document.getElementById('estadoNomeCliente').textContent = nomeCliente;
        document.getElementById('estadoAtual').textContent = estadoAtual.toUpperCase();
        document.getElementById('estadoNovoEstado').value = '';
        document.getElementById('estadoObservacoes').value = '';

        const modal = new bootstrap.Modal(document.getElementById('modalAlterarEstado'));
        modal.show();
    };

    function alterarEstado() {
        const idEncomenda = document.getElementById('estadoIdEncomenda').value;
        const novoEstado = document.getElementById('estadoNovoEstado').value;
        const observacoes = document.getElementById('estadoObservacoes').value;

        if (!novoEstado) {
            mostrarErro('Selecione o novo estado');
            return;
        }

        fetch(`/sal_algarvio/services/dashboard/orders/update_order_status.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: idEncomenda,
                estado: novoEstado,
                observacoes: observacoes
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const modalElement = document.getElementById('modalAlterarEstado');
                    const modal = bootstrap.Modal.getInstance(modalElement);
                    if (modal) {
                        modal.hide();
                    }

                    setTimeout(() => {
                        const backdrop = document.querySelector('.modal-backdrop');
                        if (backdrop) {
                            backdrop.remove();
                        }
                        document.body.classList.remove('modal-open');
                        document.body.style.overflow = '';
                        document.body.style.paddingRight = '';
                    }, 300);

                    mostrarSucesso('Estado atualizado com sucesso');
                    carregarEncomendasInterno(paginaAtual);
                } else {
                    mostrarErro(data.message || 'Erro ao atualizar estado');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            });
    }

    function formatarData(dataString) {
        const data = new Date(dataString);
        const dia = String(data.getDate()).padStart(2, '0');
        const mes = String(data.getMonth() + 1).padStart(2, '0');
        const ano = data.getFullYear();
        const hora = String(data.getHours()).padStart(2, '0');
        const minuto = String(data.getMinutes()).padStart(2, '0');
        return `${dia}/${mes}/${ano} ${hora}:${minuto}`;
    }

    function carregarDetalhesEncomenda(idEncomenda) {
        console.log('Carregar detalhes da encomenda:', idEncomenda);
    }

    function mostrarSucesso(mensagem) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3';
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${mensagem}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 4000);
    }

    function mostrarErro(mensagem) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3';
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            ${mensagem}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 4000);
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    window.verDetalhesEncomenda = function (idEncomenda) {
        fetch(`/sal_algarvio/services/dashboard/orders/get_order_details.php?id=${idEncomenda}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderizarModalDetalhes(data.encomenda, data.produtos);
                    const modal = new bootstrap.Modal(document.getElementById('modalDetalhesEncomenda'));
                    modal.show();
                } else {
                    mostrarErro('Erro ao carregar detalhes: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro ao carregar detalhes da encomenda');
            });
    };

    function renderizarModalDetalhes(encomenda, produtos) {
        const modal = document.getElementById('modalDetalhesEncomenda');

        document.getElementById('detalhesNumeroEncomenda').textContent = escapeHtml(encomenda.numero_encomenda);
        document.getElementById('detalhesNomeCliente').textContent = escapeHtml(encomenda.nome_cliente);
        document.getElementById('detalhesEmail').textContent = escapeHtml(encomenda.email);
        document.getElementById('detalhesTelefone').textContent = escapeHtml(encomenda.telefone);
        document.getElementById('detalhesMorada').textContent = escapeHtml(encomenda.morada);
        document.getElementById('detalhesCidade').textContent = escapeHtml(encomenda.cidade);
        document.getElementById('detalhesCodigoPostal').textContent = escapeHtml(encomenda.codigo_postal);
        document.getElementById('detalhesNIF').textContent = escapeHtml(encomenda.nif || '-');
        document.getElementById('detalhesMetodoEnvio').textContent = escapeHtml(encomenda.metodo_envio);
        document.getElementById('detalhesCustoEnvio').textContent = parseFloat(encomenda.custo_envio).toFixed(2);
        document.getElementById('detalhesMetodoPagamento').textContent = escapeHtml(encomenda.metodo_pagamento);
        document.getElementById('detalhesReferenciaPagamento').textContent = escapeHtml(encomenda.referencia_pagamento || '-');

        const dataEncomenda = new Date(encomenda.data_encomenda);
        document.getElementById('detalhesDataEncomenda').textContent = dataEncomenda.toLocaleDateString('pt-PT');

        document.getElementById('detalhesSubtotal').textContent = '€' + parseFloat(encomenda.subtotal).toFixed(2);
        document.getElementById('detalhesIVA').textContent = '€' + parseFloat(encomenda.iva).toFixed(2);
        document.getElementById('detalhesTotal').textContent = '€' + parseFloat(encomenda.total).toFixed(2);

        document.getElementById('detalhesEstado').innerHTML = getEstadoBadge(encomenda.estado);
        document.getElementById('detalhesPagamento').innerHTML = encomenda.pagamento_confirmado == 1
            ? '<span class="badge bg-success">Confirmado</span>'
            : '<span class="badge bg-warning text-dark">Pendente</span>';

        window.encomendaAtualAberta = {
            id: encomenda.id,
            numero: encomenda.numero_encomenda,
            cliente: encomenda.nome_cliente,
            estado: encomenda.estado
        };

        let htmlProdutos = '';
        if (produtos.length === 0) {
            htmlProdutos = '<tr><td colspan="4" class="text-center text-muted">Nenhum produto encontrado</td></tr>';
        } else {
            produtos.forEach(produto => {
                htmlProdutos += `
                    <tr>
                        <td>${escapeHtml(produto.nome_produto)}</td>
                        <td class="text-end">${produto.quantidade}</td>
                        <td class="text-end">€${parseFloat(produto.preco_unitario).toFixed(2)}</td>
                        <td class="text-end"><strong>€${parseFloat(produto.preco_total).toFixed(2)}</strong></td>
                    </tr>
                `;
            });
        }
        document.getElementById('detalhesProdutosBody').innerHTML = htmlProdutos;

        if (encomenda.observacoes) {
            document.getElementById('detalhesObservacoes').textContent = escapeHtml(encomenda.observacoes);
            document.getElementById('observacoesSection').style.display = 'block';
        } else {
            document.getElementById('observacoesSection').style.display = 'none';
        }
    }

    window.abrirModalEstadoDoDetalhes = function () {
        if (window.encomendaAtualAberta) {
            abrirModalEstado(
                window.encomendaAtualAberta.id,
                window.encomendaAtualAberta.numero,
                window.encomendaAtualAberta.cliente,
                window.encomendaAtualAberta.estado
            );
            const modal = new bootstrap.Modal(document.getElementById('modalAlterarEstado'));
            modal.show();
        }
    };

    window.carregarEncomendaPagina = function (pagina) {
        carregarEncomendasInterno(pagina);
    };
});



document.addEventListener('DOMContentLoaded', function () {
    let paginaAtual = 1;

    carregarProdutosInterno();

    document.getElementById('filterPesquisa').addEventListener('input', debounce(function () {
        carregarProdutosInterno(1);
    }, 500));
    document.getElementById('filterCategoria').addEventListener('change', function () {
        carregarProdutosInterno(1);
    });
    document.getElementById('filterStock').addEventListener('change', function () {
        carregarProdutosInterno(1);
    });

    document.getElementById('btnSalvarProduto').addEventListener('click', salvarProduto);

    document.getElementById('btnConfirmarEstoque').addEventListener('click', adicionarEstoque);

    document.querySelector('[data-bs-target="#modalAdicionarProduto"]').addEventListener('click', function () {
        resetarFormProduto();
    });

    const btnConfirmDelete = document.getElementById('btnConfirmDeleteProduct');
    if (btnConfirmDelete) {
        btnConfirmDelete.addEventListener('click', function () {
            const produtoId = document.getElementById('confirmDeleteProductId').value;
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmDeleteProduct'));
            if (modal) modal.hide();
            deletarProduto(produtoId);
        });
    }

    function carregarProdutosInterno(pagina = 1) {
        paginaAtual = pagina;
        const pesquisa = document.getElementById('filterPesquisa').value;
        const categoria = document.getElementById('filterCategoria').value;
        const stock = document.getElementById('filterStock').value;

        document.getElementById('filterLoading').classList.remove('d-none');

        const params = new URLSearchParams({
            pesquisa: pesquisa,
            categoria: categoria,
            stock: stock,
            pagina: pagina
        });

        fetch(`/sal_algarvio/services/dashboard/products/get_products_admin.php?${params}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderizarTabela(data.data);
                    renderizarPaginacao(data);
                    atualizarFiltrosCategorias(data.categorias);
                } else {
                    mostrarErro('Erro ao carregar produtos');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            })
            .finally(() => {
                document.getElementById('filterLoading').classList.add('d-none');
            });
    }

    function renderizarTabela(produtos) {
        const container = document.getElementById('tabelaProdutos');

        if (produtos.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info m-3 mb-0">
                    Nenhum produto encontrado. <a href="#" class="alert-link" data-bs-toggle="modal" data-bs-target="#modalAdicionarProduto">Criar novo produto</a>
                </div>
            `;
            return;
        }

        let html = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
        `;

        produtos.forEach(produto => {
            const statusStock = getStatusStock(produto.quantidade, produto.quantidade_minima);
            const statusBadge = getStatusBadge(produto.disponivel, statusStock);
            const precoDisplay = produto.preco_promocional ?
                `<span class="text-decoration-line-through text-muted small">€${parseFloat(produto.preco).toFixed(2)}</span><br>
                 <strong class="text-danger">€${parseFloat(produto.preco_promocional).toFixed(2)}</strong>` :
                `€${parseFloat(produto.preco).toFixed(2)}`;
            const badges = [];
            if (produto.mais_vendido) badges.push('<span class="badge bg-info text-dark">+ Vendido</span>');

            html += `
                <tr>
                    <td>
                        <strong>${escapeHtml(produto.nome)}</strong>
                        ${badges.length > 0 ? '<br>' + badges.join('') : ''}
                    </td>
                    <td>${escapeHtml(produto.categoria_nome || '-')}</td>
                    <td>${precoDisplay}</td>
                    <td>
                        <span class="badge bg-secondary">${produto.quantidade} ${escapeHtml(produto.unidade_medida || 'un')}</span>
                    </td>
                    <td>${statusBadge}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-success me-1" onclick="abrirModalEstoque(${produto.id}, '${escapeHtml(produto.nome)}', ${produto.quantidade})" title="Adicionar Estoque">
                            <i class="bi bi-plus-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editarProduto(${produto.id})" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="confirmarDelecao(${produto.id}, '${escapeHtml(produto.nome)}')" title="Deletar">
                            <i class="bi bi-trash"></i>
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
        const container = document.getElementById('paginacao');
        const { pagina_atual, total_paginas } = data;

        if (total_paginas <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '<nav aria-label="Paginação"><ul class="pagination justify-content-center mb-0">';

        if (pagina_atual > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarProdutosPagina(${pagina_atual - 1})">Anterior</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Anterior</span></li>';
        }

        const janela = 2;
        let inicio = Math.max(1, pagina_atual - janela);
        let fim = Math.min(total_paginas, pagina_atual + janela);

        if (inicio > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarProdutosPagina(1)">1</a></li>`;
            if (inicio > 2) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for (let i = inicio; i <= fim; i++) {
            if (i === pagina_atual) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarProdutosPagina(${i})">${i}</a></li>`;
            }
        }

        if (fim < total_paginas) {
            if (fim < total_paginas - 1) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarProdutosPagina(${total_paginas})">${total_paginas}</a></li>`;
        }

        if (pagina_atual < total_paginas) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarProdutosPagina(${pagina_atual + 1})">Próximo</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Próximo</span></li>';
        }

        html += '</ul></nav>';
        container.innerHTML = html;
    }

    function atualizarFiltrosCategorias(categorias) {
        const select = document.getElementById('filterCategoria');
        const selectProduto = document.getElementById('produtoCategoria');

        if (select.children.length <= 1) {
            categorias.forEach(cat => {
                const option = document.createElement('option');
                option.value = cat.id;
                option.textContent = cat.nome;
                select.appendChild(option);

                const optionProd = document.createElement('option');
                optionProd.value = cat.id;
                optionProd.textContent = cat.nome;
                selectProduto.appendChild(optionProd);
            });
        }
    }

    function getStatusStock(quantidade, quantidadeMinima) {
        if (quantidade === 0) return 'esgotado';
        if (quantidade <= quantidadeMinima) return 'baixo';
        return 'disponivel';
    }

    function getStatusBadge(disponivel, statusStock) {
        if (!disponivel) {
            return '<span class="badge bg-danger">Indisponível</span>';
        }

        switch (statusStock) {
            case 'esgotado':
                return '<span class="badge bg-danger">Esgotado</span>';
            case 'baixo':
                return '<span class="badge bg-warning">Stock Baixo</span>';
            case 'disponivel':
                return '<span class="badge bg-success">Disponível</span>';
            default:
                return '-';
        }
    }

    window.editarProduto = function (produtoId) {
        fetch(`/sal_algarvio/services/dashboard/products/get_product.php?id=${produtoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const produto = data.data;

                    document.getElementById('produtoId').value = produto.id;
                    document.getElementById('produtoNome').value = produto.nome || '';
                    document.getElementById('produtoDescricaoCurta').value = produto.descricao_curta || '';
                    document.getElementById('produtoDescricaoLonga').value = produto.descricao_longa || '';
                    document.getElementById('produtoCategoria').value = produto.id_categoria || '';
                    document.getElementById('produtoPreco').value = produto.preco || '';
                    document.getElementById('produtoPrecoPromocional').value = produto.preco_promocional || '';
                    document.getElementById('produtoQuantidade').value = produto.quantidade || 0;
                    document.getElementById('produtoQuantidadeMinima').value = produto.quantidade_minima || 5;
                    document.getElementById('produtoPeso').value = produto.peso || '';
                    document.getElementById('produtoUnidadeMedida').value = produto.unidade_medida || 'unidade';
                    document.getElementById('produtoDisponivel').checked = produto.disponivel == 1;
                    document.getElementById('produtoDestaque').checked = produto.destaque == 1;
                    document.getElementById('produtoMaisVendido').checked = produto.mais_vendido == 1;

                    document.getElementById('modalAdicionarProdutoLabel').textContent = 'Editar Produto';

                    const modal = new bootstrap.Modal(document.getElementById('modalAdicionarProduto'));
                    modal.show();
                } else {
                    mostrarErro(data.message || 'Erro ao carregar produto');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro ao carregar produto');
            });
    };

    window.confirmarDelecao = function (produtoId, nomeProduto) {
        document.getElementById('confirmDeleteProductName').textContent = nomeProduto;
        document.getElementById('confirmDeleteProductId').value = produtoId;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmDeleteProduct'));
        modal.show();
    };

    window.abrirModalEstoque = function (produtoId, nomeProduto, estoqueAtual) {
        document.getElementById('estoqueIdProduto').value = produtoId;
        document.getElementById('estoqueNomeProduto').textContent = nomeProduto;
        document.getElementById('estoqueAtual').textContent = estoqueAtual;
        document.getElementById('estoqueQuantidade').value = 1;

        const modal = new bootstrap.Modal(document.getElementById('modalAdicionarEstoque'));
        modal.show();
    };

    function deletarProduto(produtoId) {
        fetch(`/sal_algarvio/services/dashboard/products/delete_product.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: produtoId })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarSucesso('Produto deletado com sucesso');
                    carregarProdutosInterno(paginaAtual);
                } else {
                    mostrarErro(data.message || 'Erro ao deletar produto');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            });
    }

    function adicionarEstoque() {
        const produtoId = document.getElementById('estoqueIdProduto').value;
        const quantidade = parseInt(document.getElementById('estoqueQuantidade').value);

        if (!quantidade || quantidade < 1) {
            mostrarErro('Informe uma quantidade válida');
            return;
        }

        fetch(`/sal_algarvio/services/dashboard/products/add_stock.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: produtoId,
                quantidade: quantidade
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const modalElement = document.getElementById('modalAdicionarEstoque');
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

                    mostrarSucesso('Estoque atualizado com sucesso');
                    carregarProdutosInterno(paginaAtual);
                } else {
                    mostrarErro(data.message || 'Erro ao atualizar estoque');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            });
    }

    function salvarProduto() {
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

        const formData = {
            id: document.getElementById('produtoId').value || null,
            nome: document.getElementById('produtoNome').value,
            descricao_curta: document.getElementById('produtoDescricaoCurta').value,
            descricao_longa: document.getElementById('produtoDescricaoLonga').value,
            id_categoria: document.getElementById('produtoCategoria').value,
            preco: document.getElementById('produtoPreco').value,
            preco_promocional: document.getElementById('produtoPrecoPromocional').value || null,
            quantidade: document.getElementById('produtoQuantidade').value,
            quantidade_minima: document.getElementById('produtoQuantidadeMinima').value,
            peso: document.getElementById('produtoPeso').value || null,
            unidade_medida: document.getElementById('produtoUnidadeMedida').value,
            disponivel: document.getElementById('produtoDisponivel').checked ? 1 : 0,
            destaque: document.getElementById('produtoDestaque').checked ? 1 : 0,
            mais_vendido: document.getElementById('produtoMaisVendido').checked ? 1 : 0
        };

        let temErro = false;

        if (!formData.nome) {
            marcarCampoInvalido('produtoNome', 'O nome do produto é obrigatório');
            temErro = true;
        }

        if (!formData.id_categoria) {
            marcarCampoInvalido('produtoCategoria', 'Selecione uma categoria');
            temErro = true;
        }

        if (!formData.preco || parseFloat(formData.preco) <= 0) {
            marcarCampoInvalido('produtoPreco', 'Informe um preço válido');
            temErro = true;
        }

        if (temErro) {
            mostrarErro('Preencha todos os campos obrigatórios corretamente');
            return;
        }

        fetch(`/sal_algarvio/services/dashboard/products/save_product.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const modalElement = document.getElementById('modalAdicionarProduto');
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

                    mostrarSucesso('Produto salvo com sucesso');
                    resetarFormProduto();
                    carregarProdutosInterno(paginaAtual);
                } else {
                    mostrarErro(data.message || 'Erro ao salvar produto');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            });
    }

    function resetarFormProduto() {
        document.getElementById('formProduto').reset();
        document.getElementById('produtoId').value = '';
        document.getElementById('modalAdicionarProdutoLabel').textContent = 'Novo Produto';
    }

    function marcarCampoInvalido(idCampo, mensagem) {
        const campo = document.getElementById(idCampo);
        campo.classList.add('is-invalid');

        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        feedback.textContent = mensagem;
        campo.parentNode.appendChild(feedback);

        campo.addEventListener('input', function () {
            campo.classList.remove('is-invalid');
            const feedback = campo.parentNode.querySelector('.invalid-feedback');
            if (feedback) feedback.remove();
        }, { once: true });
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

    window.carregarProdutosPagina = function (pagina) {
        carregarProdutosInterno(pagina);
    };
});

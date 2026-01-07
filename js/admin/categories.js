document.addEventListener('DOMContentLoaded', function () {
    let paginaAtual = 1;

    carregarCategoriasInterno();

    document.getElementById('filterPesquisaCategoria').addEventListener('input', debounce(function () {
        carregarCategoriasInterno(1);
    }, 500));

    document.getElementById('filterStatusCategoria').addEventListener('change', function () {
        carregarCategoriasInterno(1);
    });

    document.getElementById('btnLimparFiltrosCategoria').addEventListener('click', function () {
        document.getElementById('filterPesquisaCategoria').value = '';
        document.getElementById('filterStatusCategoria').value = 'all';
        carregarCategoriasInterno(1);
    });

    document.getElementById('btnNovaCategoria').addEventListener('click', function () {
        abrirModalCategoria();
    });

    document.getElementById('btnSalvarCategoria').addEventListener('click', salvarCategoria);

    const btnConfirmDeleteCategory = document.getElementById('btnConfirmDeleteCategory');
    if (btnConfirmDeleteCategory) {
        btnConfirmDeleteCategory.addEventListener('click', function () {
            const id = document.getElementById('confirmDeleteCategoryId').value;
            const formData = new FormData();
            formData.append('id', id);

            fetch('/sal_algarvio/services/dashboard/categories/delete_category.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmDeleteCategory'));
                    if (modal) modal.hide();
                    if (data.success) {
                        mostrarSucesso(data.message);
                        carregarCategoriasInterno(1);
                    } else {
                        mostrarErro(data.message);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    mostrarErro('Erro ao deletar categoria');
                });
        });
    }

    function carregarCategoriasInterno(pagina = 1) {
        paginaAtual = pagina;
        const pesquisa = document.getElementById('filterPesquisaCategoria').value;
        const status = document.getElementById('filterStatusCategoria').value;

        document.getElementById('filterLoadingCategoria').classList.remove('d-none');

        const params = new URLSearchParams({
            pesquisa: pesquisa,
            status: status,
            pagina: pagina
        });

        fetch(`/sal_algarvio/services/dashboard/categories/get_categories_admin.php?${params}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderizarTabela(data.data);
                    renderizarPaginacao(data);
                } else {
                    mostrarErro('Erro ao carregar categorias');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            })
            .finally(() => {
                document.getElementById('filterLoadingCategoria').classList.add('d-none');
            });
    }

    function renderizarTabela(categorias) {
        const container = document.getElementById('tabelaCategorias');

        if (categorias.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info m-3 mb-0">
                    Nenhuma categoria encontrada com os filtros selecionados.
                </div>
            `;
            return;
        }

        let html = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Imagem</th>
                        <th>Ordem</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
        `;

        categorias.forEach(categoria => {
            const statusBadge = categoria.ativa == 1
                ? '<span class="badge bg-success">Ativa</span>'
                : '<span class="badge bg-secondary">Inativa</span>';

            const descricao = categoria.descricao ? escapeHtml(categoria.descricao).substring(0, 50) + '...' : '<em class="text-muted">Sem descrição</em>';
            const imagem = categoria.imagem ? '<i class="bi bi-image"></i>' : '<span class="text-muted">-</span>';

            html += `
                <tr>
                    <td><strong>${escapeHtml(categoria.nome)}</strong></td>
                    <td>${descricao}</td>
                    <td>${imagem}</td>
                    <td>${categoria.ordem}</td>
                    <td>${statusBadge}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editarCategoria(${categoria.id})" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deletarCategoria(${categoria.id}, '${escapeHtml(categoria.nome)}')" title="Deletar">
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
        const container = document.getElementById('paginacaoCategoria');
        const { pagina_atual, total_paginas } = data;

        if (total_paginas <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '<nav aria-label="Paginação"><ul class="pagination justify-content-center mb-0">';

        if (pagina_atual > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarCategoriaPagina(${pagina_atual - 1})">Anterior</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Anterior</span></li>';
        }

        const janela = 2;
        let inicio = Math.max(1, pagina_atual - janela);
        let fim = Math.min(total_paginas, pagina_atual + janela);

        if (inicio > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarCategoriaPagina(1)">1</a></li>`;
            if (inicio > 2) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for (let i = inicio; i <= fim; i++) {
            if (i === pagina_atual) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarCategoriaPagina(${i})">${i}</a></li>`;
            }
        }

        if (fim < total_paginas) {
            if (fim < total_paginas - 1) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarCategoriaPagina(${total_paginas})">${total_paginas}</a></li>`;
        }

        if (pagina_atual < total_paginas) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarCategoriaPagina(${pagina_atual + 1})">Próximo</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Próximo</span></li>';
        }

        html += '</ul></nav>';
        container.innerHTML = html;
    }

    function abrirModalCategoria(id = null) {
        const modal = document.getElementById('modalCategoria');

        document.getElementById('categId').value = '';
        document.getElementById('categNome').value = '';
        document.getElementById('categDescricao').value = '';
        document.getElementById('categImagem').value = '';
        document.getElementById('categOrdem').value = '0';
        document.getElementById('categAtiva').checked = true;
        document.getElementById('categNomeError').classList.add('d-none');
        document.getElementById('modalCategoriaLabel').textContent = 'Nova Categoria';

        if (id) {
            fetch(`/sal_algarvio/services/dashboard/categories/get_category.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('categId').value = data.categoria.id;
                        document.getElementById('categNome').value = data.categoria.nome;
                        document.getElementById('categDescricao').value = data.categoria.descricao || '';
                        document.getElementById('categImagem').value = data.categoria.imagem || '';
                        document.getElementById('categOrdem').value = data.categoria.ordem;
                        document.getElementById('categAtiva').checked = data.categoria.ativa == 1;
                        document.getElementById('modalCategoriaLabel').textContent = 'Editar Categoria';

                        const bsModal = new bootstrap.Modal(modal);
                        bsModal.show();
                    } else {
                        mostrarErro('Erro ao carregar categoria');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    mostrarErro('Erro ao carregar categoria');
                });
        } else {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }

    function salvarCategoria() {
        const id = document.getElementById('categId').value;
        const nome = document.getElementById('categNome').value.trim();
        const descricao = document.getElementById('categDescricao').value.trim();
        const imagem = document.getElementById('categImagem').value.trim();
        const ordem = document.getElementById('categOrdem').value;
        const ativa = document.getElementById('categAtiva').checked;

        if (!nome) {
            document.getElementById('categNomeError').textContent = 'Nome é obrigatório';
            document.getElementById('categNomeError').classList.remove('d-none');
            document.getElementById('categNome').classList.add('is-invalid');
            return;
        }
        document.getElementById('categNomeError').classList.add('d-none');
        document.getElementById('categNome').classList.remove('is-invalid');

        const formData = new FormData();
        if (id) formData.append('id', id);
        formData.append('nome', nome);
        formData.append('descricao', descricao);
        formData.append('imagem', imagem);
        formData.append('ordem', ordem);
        if (ativa) formData.append('ativa', '1');

        fetch('/sal_algarvio/services/dashboard/categories/save_category.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalCategoria')).hide();
                    mostrarSucesso(data.message);
                    carregarCategoriasInterno(1);
                } else {
                    mostrarErro(data.message);
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro ao salvar categoria');
            });
    }

    window.editarCategoria = function (id) {
        abrirModalCategoria(id);
    };

    window.deletarCategoria = function (id, nome) {
        document.getElementById('confirmDeleteCategoryName').textContent = nome;
        document.getElementById('confirmDeleteCategoryId').value = id;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmDeleteCategory'));
        modal.show();
    };

    window.carregarCategoriaPagina = function (pagina) {
        carregarCategoriasInterno(pagina);
    };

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

    function mostrarSucesso(msg) {
        showToast(msg, 'success');
    }

    function mostrarErro(msg) {
        showToast('Erro: ' + msg, 'danger');
    }

    function showToast(msg, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            ${msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3500);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
});

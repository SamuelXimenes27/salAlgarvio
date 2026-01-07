document.addEventListener('DOMContentLoaded', function () {
    let paginaAtual = 1;

    carregarUtilizadores();

    document.getElementById('filterPesquisaUtilizador').addEventListener('input', debounce(function () {
        carregarUtilizadores(1);
    }, 500));

    document.getElementById('filterTipoUtilizador').addEventListener('change', function () {
        carregarUtilizadores(1);
    });

    document.getElementById('filterEstadoUtilizador').addEventListener('change', function () {
        carregarUtilizadores(1);
    });

    document.getElementById('btnLimparFiltrosUtilizador').addEventListener('click', function () {
        document.getElementById('filterPesquisaUtilizador').value = '';
        document.getElementById('filterTipoUtilizador').value = 'all';
        document.getElementById('filterEstadoUtilizador').value = 'all';
        carregarUtilizadores(1);
    });

    document.getElementById('btnNovoUtilizador').addEventListener('click', function () {
        abrirModalUtilizador();
    });

    document.getElementById('btnSalvarUtilizador').addEventListener('click', salvarUtilizador);

    const btnConfirmDeleteUser = document.getElementById('btnConfirmDeleteUser');
    if (btnConfirmDeleteUser) {
        btnConfirmDeleteUser.addEventListener('click', function () {
            const id = document.getElementById('confirmDeleteUserId').value;
            const formData = new FormData();
            formData.append('id', id);

            fetch('/sal_algarvio/services/dashboard/users/delete_user.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalConfirmDeleteUser'));
                    if (modal) modal.hide();
                    if (data.success) {
                        mostrarSucesso(data.message || 'Utilizador excluído');
                        carregarUtilizadores(1);
                    } else {
                        mostrarErro(data.message || 'Erro ao excluir utilizador');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    mostrarErro('Erro ao excluir utilizador');
                });
        });
    }

    function carregarUtilizadores(pagina = 1) {
        paginaAtual = pagina;
        const pesquisa = document.getElementById('filterPesquisaUtilizador').value;
        const tipo = document.getElementById('filterTipoUtilizador').value;
        const estado = document.getElementById('filterEstadoUtilizador').value;

        document.getElementById('filterLoadingUtilizador').classList.remove('d-none');

        const params = new URLSearchParams({
            pesquisa: pesquisa,
            tipo: tipo,
            estado: estado,
            pagina: pagina
        });

        fetch(`/sal_algarvio/services/dashboard/users/get_users.php?${params}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderizarTabela(data.data);
                    renderizarPaginacao(data);
                } else {
                    mostrarErro(data.message || 'Erro ao carregar utilizadores');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro na requisição');
            })
            .finally(() => {
                document.getElementById('filterLoadingUtilizador').classList.add('d-none');
            });
    }

    function renderizarTabela(utilizadores) {
        const container = document.getElementById('tabelaUtilizadores');

        if (!utilizadores || utilizadores.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info m-3 mb-0">
                    Nenhum utilizador encontrado com os filtros selecionados.
                </div>
            `;
            return;
        }

        let html = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Registo</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
        `;

        utilizadores.forEach(user => {
            const tipoBadge = user.tipo === 'admin'
                ? '<span class="badge bg-danger">Admin</span>'
                : '<span class="badge bg-primary">Cliente</span>';
            const estadoBadge = user.ativo == 1
                ? '<span class="badge bg-success">Ativo</span>'
                : '<span class="badge bg-secondary">Inativo</span>';

            html += `
                <tr>
                    <td><strong>${escapeHtml(user.nome_completo || '')}</strong></td>
                    <td>${escapeHtml(user.username || '')}</td>
                    <td>${escapeHtml(user.email || '')}</td>
                    <td>${tipoBadge}</td>
                    <td>${estadoBadge}</td>
                    <td>${user.data_registo ? new Date(user.data_registo).toLocaleDateString('pt-PT') : '-'}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editarUtilizador(${user.id})" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deletarUtilizador(${user.id}, '${escapeHtml(user.nome_completo || '')}')" title="Excluir">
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
        const container = document.getElementById('paginacaoUtilizador');
        const { pagina_atual, total_paginas } = data;

        if (total_paginas <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '<nav aria-label="Paginação"><ul class="pagination justify-content-center mb-0">';

        if (pagina_atual > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarUtilizadorPagina(${pagina_atual - 1})">Anterior</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Anterior</span></li>';
        }

        const janela = 2;
        let inicio = Math.max(1, pagina_atual - janela);
        let fim = Math.min(total_paginas, pagina_atual + janela);

        if (inicio > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarUtilizadorPagina(1)">1</a></li>`;
            if (inicio > 2) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }

        for (let i = inicio; i <= fim; i++) {
            if (i === pagina_atual) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarUtilizadorPagina(${i})">${i}</a></li>`;
            }
        }

        if (fim < total_paginas) {
            if (fim < total_paginas - 1) {
                html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarUtilizadorPagina(${total_paginas})">${total_paginas}</a></li>`;
        }

        if (pagina_atual < total_paginas) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.carregarUtilizadorPagina(${pagina_atual + 1})">Próximo</a></li>`;
        } else {
            html += '<li class="page-item disabled"><span class="page-link">Próximo</span></li>';
        }

        html += '</ul></nav>';
        container.innerHTML = html;
    }

    function abrirModalUtilizador(id = null) {
        const modal = document.getElementById('modalUtilizador');

        document.getElementById('userId').value = '';
        document.getElementById('userNome').value = '';
        document.getElementById('userEmail').value = '';
        document.getElementById('userUsername').value = '';
        document.getElementById('userTipo').value = 'cliente';
        document.getElementById('userTelefone').value = '';
        document.getElementById('userPassword').value = '';
        document.getElementById('userPasswordConfirm').value = '';
        document.getElementById('userAtivo').checked = true;
        document.getElementById('userNomeError').classList.add('d-none');
        document.getElementById('userEmailError').classList.add('d-none');
        document.getElementById('userUsernameError').classList.add('d-none');
        document.getElementById('passwordHelper').textContent = '(obrigatória)';
        document.getElementById('modalUtilizadorLabel').textContent = 'Novo Utilizador';

        if (id) {
            fetch(`/sal_algarvio/services/dashboard/users/get_user.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.user) {
                        document.getElementById('userId').value = data.user.id;
                        document.getElementById('userNome').value = data.user.nome_completo || '';
                        document.getElementById('userEmail').value = data.user.email || '';
                        document.getElementById('userUsername').value = data.user.username || '';
                        document.getElementById('userTipo').value = data.user.tipo || 'cliente';
                        document.getElementById('userTelefone').value = data.user.telefone || '';
                        document.getElementById('userAtivo').checked = data.user.ativo == 1;
                        document.getElementById('passwordHelper').textContent = '(opcional)';
                        document.getElementById('modalUtilizadorLabel').textContent = 'Editar Utilizador';

                        const bsModal = new bootstrap.Modal(modal);
                        bsModal.show();
                    } else {
                        mostrarErro(data.message || 'Erro ao carregar utilizador');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    mostrarErro('Erro ao carregar utilizador');
                });
        } else {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }

    function salvarUtilizador() {
        const id = document.getElementById('userId').value;
        const nome = document.getElementById('userNome').value.trim();
        const email = document.getElementById('userEmail').value.trim();
        const username = document.getElementById('userUsername').value.trim();
        const tipo = document.getElementById('userTipo').value;
        const telefone = document.getElementById('userTelefone').value.trim();
        const password = document.getElementById('userPassword').value;
        const passwordConfirm = document.getElementById('userPasswordConfirm').value;
        const ativo = document.getElementById('userAtivo').checked;

        let valido = true;

        if (!nome) {
            document.getElementById('userNomeError').textContent = 'Nome é obrigatório';
            document.getElementById('userNomeError').classList.remove('d-none');
            valido = false;
        } else {
            document.getElementById('userNomeError').classList.add('d-none');
        }

        if (!email) {
            document.getElementById('userEmailError').textContent = 'Email é obrigatório';
            document.getElementById('userEmailError').classList.remove('d-none');
            valido = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            document.getElementById('userEmailError').textContent = 'Email inválido';
            document.getElementById('userEmailError').classList.remove('d-none');
            valido = false;
        } else {
            document.getElementById('userEmailError').classList.add('d-none');
        }

        if (!username) {
            document.getElementById('userUsernameError').textContent = 'Username é obrigatório';
            document.getElementById('userUsernameError').classList.remove('d-none');
            valido = false;
        } else {
            document.getElementById('userUsernameError').classList.add('d-none');
        }

        if (!id && !password) {
            mostrarErro('Password é obrigatória para novo utilizador');
            valido = false;
        }

        if (password || passwordConfirm) {
            if (password !== passwordConfirm) {
                mostrarErro('As passwords não coincidem');
                valido = false;
            }
            if (password && password.length < 6) {
                mostrarErro('A password deve ter pelo menos 6 caracteres');
                valido = false;
            }
        }

        if (!valido) return;

        const formData = new FormData();
        if (id) formData.append('id', id);
        formData.append('nome', nome);
        formData.append('email', email);
        formData.append('username', username);
        formData.append('tipo', tipo);
        formData.append('telefone', telefone);
        if (ativo) formData.append('ativo', '1');
        if (password) formData.append('password', password);

        fetch('/sal_algarvio/services/dashboard/users/save_user.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalUtilizador')).hide();
                    mostrarSucesso(data.message || 'Utilizador salvo');
                    carregarUtilizadores(1);
                } else {
                    mostrarErro(data.message || 'Erro ao salvar utilizador');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                mostrarErro('Erro ao salvar utilizador');
            });
    }

    window.editarUtilizador = function (id) {
        abrirModalUtilizador(id);
    };

    window.deletarUtilizador = function (id, nome) {
        document.getElementById('confirmDeleteUserName').textContent = nome;
        document.getElementById('confirmDeleteUserId').value = id;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmDeleteUser'));
        modal.show();
    };

    window.carregarUtilizadorPagina = function (pagina) {
        carregarUtilizadores(pagina);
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

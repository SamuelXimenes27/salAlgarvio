window.categoriasCache = null;

document.addEventListener('DOMContentLoaded', function () {
    carregarCategoriasMenu();
    carregarCategoriasFiltros();
    atualizarTituloPagina();
});

function carregarCategoriasMenu() {
    const dropdown = document.getElementById('categoriasDropdown');

    if (!dropdown) return;

    fetch('/sal_algarvio/services/categories/get_active.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                let html = '';

                data.data.forEach(categoria => {
                    html += `<li><a class="dropdown-item" href="?p=produtos&categoria=${categoria.id}" data-categoria-id="${categoria.id}" data-categoria-nome="${categoria.nome}">${categoria.nome}</a></li>`;
                });

                html += '<li><hr class="dropdown-divider"></li>';

                html += '<li><a class="dropdown-item" href="?p=produtos">Todos os Produtos</a></li>';

                dropdown.innerHTML = html;
            } else {
                dropdown.innerHTML = '<li><span class="dropdown-item disabled">Nenhuma categoria disponível</span></li>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar categorias:', error);
            dropdown.innerHTML = '<li><span class="dropdown-item disabled">Erro ao carregar</span></li>';
        });
}

function carregarCategoriasFiltros() {
    const filtroContainer = document.querySelector('[data-filtro-categorias]');

    if (!filtroContainer) return;

    fetch('/sal_algarvio/services/categories/get_active_with_count.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                window.categoriasCache = data.data;

                const urlParams = new URLSearchParams(window.location.search);
                const categoriaAtual = urlParams.get('categoria');

                let html = `
                    <a href="?p=produtos"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${!categoriaAtual ? 'active' : ''}" data-all-products="true">
                        Todas as Categorias
                        <span class="badge bg-primary rounded-pill">${data.data.reduce((sum, c) => sum + parseInt(c.total_produtos), 0)}</span>
                    </a>
                `;

                data.data.forEach(categoria => {
                    const isActive = categoriaAtual == categoria.id ? 'active' : '';
                    html += `
                        <a href="?p=produtos&categoria=${categoria.id}"
                            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center ${isActive}"
                            data-categoria-id="${categoria.id}"
                            data-categoria-nome="${categoria.nome}">
                            ${categoria.nome}
                            <span class="badge bg-secondary rounded-pill">${categoria.total_produtos}</span>
                        </a>
                    `;
                });

                filtroContainer.innerHTML = html;

                atualizarTituloPagina();
            }
        })
        .catch(error => console.error('Erro ao carregar filtros de categorias:', error));
}

function atualizarTituloPagina() {
    const titleElement = document.getElementById('page-title');
    if (!titleElement) return;

    const urlParams = new URLSearchParams(window.location.search);
    const categoriaId = urlParams.get('categoria');
    const search = urlParams.get('search');

    if (search) {
        titleElement.textContent = `Resultados para: ${search}`;
    } else if (categoriaId) {
        let categoriaNome = null;

        if (window.categoriasCache) {
            const categoria = window.categoriasCache.find(c => c.id == categoriaId);
            if (categoria) {
                categoriaNome = categoria.nome;
            }
        }

        if (!categoriaNome) {
            const categoriaLink = document.querySelector(`a[data-categoria-id="${categoriaId}"]`);
            if (categoriaLink) {
                categoriaNome = categoriaLink.getAttribute('data-categoria-nome');
            }
        }

        if (categoriaNome) {
            titleElement.textContent = categoriaNome;
        } else {
            titleElement.textContent = 'Todos os Produtos';
        }
    } else {
        titleElement.textContent = 'Todos os Produtos';
    }
}


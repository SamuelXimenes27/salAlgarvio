let currentSort = 'nome_asc';

function loadProducts(filters = {}) {
    if (filters.sort) {
        currentSort = filters.sort;
    }

    const params = new URLSearchParams({
        categoria: filters.categoria || 0,
        search: filters.search || '',
        pagina: filters.pagina || 1,
        limite: filters.limite || 12,
        sort: currentSort
    });

    const apiUrl = 'services/products/get_list.php?' + params.toString();

    $.ajax({
        url: apiUrl,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                renderProducts(response.products);
                renderPagination(response.pagina, response.total_paginas);
                $('#total-products').text('(' + response.total + ' produtos)');
                updateSortDropdownText();
                setupSortOptions();
            } else {
                $('#products-container').html(`
                <div class="col-12">
                    <div class="alert alert-danger text-center py-5">
                        <h4>${response.message || 'Erro ao carregar produtos'}</h4>
                    </div>
                </div>
            `);
            }
        },
        error: function (xhr, status, error) {
            $('#products-container').html(`
            <div class="col-12">
                <div class="alert alert-danger text-center py-5">
                    <h4>Erro de conexão. Tente novamente.</h4>
                    <p class="small">Status: ${status}</p>
                    <p class="small">Erro: ${error}</p>
                    <button class="btn btn-outline-danger mt-2" onclick="loadProducts()">
                        Tentar Novamente
                    </button>
                </div>
            </div>
        `);
        }
    });
}

function updateSortDropdownText() {
    const sortTexts = {
        'nome_asc': 'Nome (A-Z)',
        'nome_desc': 'Nome (Z-A)',
        'preco_asc': 'Preço (Menor)',
        'preco_desc': 'Preço (Maior)',
        'mais_vendidos': 'Mais Vendidos',
        'novos': 'Mais Recentes'
    };

    $('#sort-dropdown').html(`<i class="bi bi-sort-down"></i> ${sortTexts[currentSort]}`);
}

function setupSortOptions() {
    $('.sort-option').each(function () {
        const sort = $(this).data('sort');
        $(this).find('.bi-check').remove();

        if (sort === currentSort) {
            $(this).prepend('<i class="bi bi-check me-2"></i>');
            $(this).addClass('active-sort');
        } else {
            $(this).removeClass('active-sort');
        }
    });
}

function renderProducts(products) {
    if (products.length === 0) {
        $('#products-container').html(`
        <div class="col-12">
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-info-circle display-4 mb-3"></i>
                <h4>Nenhum produto encontrado</h4>
                <p>Tente ajustar os filtros ou a ordenação.</p>
            </div>
        </div>
    `);
        return;
    }

    $('#products-container').addClass('products-updating');

    let html = '<div class="row">';

    products.forEach(product => {
        let stockBadge = '';
        let stockClass = 'success';
        let stockText = 'Em stock';

        if (product.stock_status === 'esgotado') {
            stockBadge = '<span class="badge bg-danger badge-stock">Esgotado</span>';
            stockClass = 'danger';
            stockText = 'Esgotado';
        } else if (product.stock_status === 'poucas_unidades') {
            stockBadge = `<span class="badge bg-warning text-dark badge-stock">Poucas Unidades (${product.quantidade})</span>`;
            stockClass = 'warning';
            stockText = 'Poucas unidades';
        }

        const isMaisVendido = currentSort === 'mais_vendidos' && (product.id == 1 || product.id == 3);
        const maisVendidoBadge = isMaisVendido ? '<span class="badge bg-warning badge-stock" style="top: 40px;"><i class="bi bi-trophy"></i> Popular</span>' : '';

        const isNovo = currentSort === 'novos' && product.id >= 8;
        const novoBadge = isNovo ? '<span class="badge bg-info badge-stock" style="top: 40px;"><i class="bi bi-star"></i> Novo</span>' : '';

        html += `
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card product-card h-100">
            ${stockBadge}
            ${maisVendidoBadge}
            ${novoBadge}
            <div class="product-img-container" style="height: 200px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                <img src="${product.imagem_principal || 'https://via.placeholder.com/400x300/1A5276/FFFFFF?text=Produto'}" 
                     class="card-img-top product-img" 
                     alt="${product.nome}"
                     style="max-height: 100%; width: auto; object-fit: contain;">
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">${product.nome}</h5>
                <p class="card-text text-muted flex-grow-1">${product.descricao_curta}</p>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <span class="product-price">€${parseFloat(product.preco).toFixed(2)}</span>
                    <button class="btn btn-primary btn-sm add-to-cart" 
                            data-id="${product.id}"
                            ${product.stock_status === 'esgotado' ? 'disabled' : ''}
                            title="${product.stock_status === 'esgotado' ? 'Produto esgotado' : 'Adicionar ao carrinho'}">
                        ${product.stock_status === 'esgotado' ?
                '<i class="bi bi-x-circle"></i>' :
                '<i class="bi bi-cart-plus"></i>'}
                    </button>
                </div>
            </div>
        </div>
    </div>`;
    });

    html += '</div>';

    setTimeout(() => {
        $('#products-container').html(html).removeClass('products-updating');

        $('[title]').tooltip({
            trigger: 'hover',
            placement: 'top'
        });
    }, 300);
}

function renderPagination(currentPage, totalPages) {
    if (totalPages <= 1) {
        $('#pagination').html('');
        return;
    }

    let html = '';

    if (currentPage > 1) {
        html += `<li class="page-item">
                <a class="page-link" href="#" data-page="${currentPage - 1}" title="Página anterior">
                    <i class="bi bi-chevron-left"></i>
                </a>
             </li>`;
    }

    const maxPagesToShow = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
    let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

    if (endPage - startPage + 1 < maxPagesToShow) {
        startPage = Math.max(1, endPage - maxPagesToShow + 1);
    }

    if (startPage > 1) {
        html += `<li class="page-item">
                <a class="page-link" href="#" data-page="1">1</a>
             </li>`;
        if (startPage > 2) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    for (let i = startPage; i <= endPage; i++) {
        html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
             </li>`;
    }

    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        html += `<li class="page-item">
                <a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a>
             </li>`;
    }

    if (currentPage < totalPages) {
        html += `<li class="page-item">
                <a class="page-link" href="#" data-page="${currentPage + 1}" title="Próxima página">
                    <i class="bi bi-chevron-right"></i>
                </a>
             </li>`;
    }

    $('#pagination').html(html);
}

function addToCart(productId, quantity) {
    $.ajax({
        url: '/sal_algarvio/services/shop_cart/add_item.php',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            product_id: productId,
            quantity: quantity
        }),
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                updateCartCount();
                showAlert(`"${response.product.nome}" adicionado ao carrinho!`, 'success');
            } else {
                showAlert(response.message || 'Erro ao adicionar produto', 'danger');
            }
        },
        error: function (xhr) {
            const msg = xhr?.responseJSON?.message || 'Stock insuficiente ou erro ao adicionar ao carrinho';
            showAlert(msg, 'danger');
        }
    });
}

function updateCartCount() {
    $.ajax({
        url: '/sal_algarvio/services/shop_cart/get_count.php',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                $('#cart-count').text(response.count);
                $('#cart-count-mobile').text(response.count);
            }
        }
    });
}

function showAlert(message, type) {
    const $alert = $(`
        <div class="alert alert-${type} alert-dismissible fade show position-fixed z-3" 
            role="alert" style="min-width: 300px; max-width: 90%; top: 120px; right: 16px; left: auto;">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    `);

    $('body').append($alert);

    setTimeout(() => {
        $alert.alert('close');
    }, 3200);
}

$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const urlSort = urlParams.get('sort');
    if (urlSort) {
        currentSort = urlSort;
    }

    const categoria_id = window.categoria_id || 0;
    const search = window.search || '';

    loadProducts({
        categoria: categoria_id,
        search: search,
        pagina: 1,
        limite: 12,
        sort: currentSort
    });

    setupSortOptions();

    $(document).on('click', '.sort-option', function (e) {
        e.preventDefault();
        const sort = $(this).data('sort');

        currentSort = sort;

        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort', sort);
        window.history.replaceState({}, '', '?' + urlParams.toString());

        loadProducts({
            sort: sort,
            pagina: 1
        });

        setupSortOptions();
        $('.dropdown-menu').removeClass('show');
    });

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            loadProducts({
                pagina: page,
                sort: currentSort
            });

            $('html, body').animate({
                scrollTop: $('#products-container').offset().top - 100
            }, 500);
        }
    });

    $(document).off('click', '.add-to-cart');

    $(document).on('click', '.add-to-cart', function () {
        const productId = $(this).data('id');
        addToCart(productId, 1);
    });

    $(document).on('click', '#clear-filters', function () {
        currentSort = 'nome_asc';

        window.history.replaceState({}, '', '?p=produtos');

        $('h1').html(`
        Todos os Produtos
        <small class="text-muted fs-6" id="total-products">(carregando...)</small>
    `);

        $('#sort-dropdown').html('<i class="bi bi-sort-down"></i> Ordenar');

        $('.list-group-item').removeClass('active');

        $('.list-group-item:first').addClass('active');

        loadProducts({
            categoria: 0,
            search: '',
            pagina: 1,
            sort: 'nome_asc'
        });

        $('#filtersOffcanvas').offcanvas('hide');

        setupSortOptions();
    });
});


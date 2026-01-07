<?php
$categoria_id = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
?>

<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item active">Produtos</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 d-none d-lg-block">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Categorias</h6>
                            <div class="list-group list-group-flush" data-filtro-categorias>
                                <div class="text-center py-3">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Carregando...</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-outline-secondary w-100" id="clear-filters">
                            <i class="bi bi-x-circle"></i> Limpar Filtros
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h1 class="h3 fw-bold mb-0">
                            <span id="page-title">Todos os Produtos</span>
                            <small class="text-muted fs-6" id="total-products">(10 produtos)</small>
                        </h1>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end gap-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" id="sort-dropdown">
                                    <i class="bi bi-sort-down"></i> Ordenar
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="nome_asc">Nome (A-Z)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="nome_desc">Nome (Z-A)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="preco_asc">Preço (Menor)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="preco_desc">Preço (Maior)</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="mais_vendidos">Mais Vendidos</a></li>
                                    <li><a class="dropdown-item sort-option" href="#" data-sort="novos">Mais Recentes</a></li>
                                </ul>
                            </div>

                            <button class="btn btn-primary d-lg-none" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#filtersOffcanvas">
                                <i class="bi bi-funnel"></i> Filtros
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row mb-4 d-lg-none">
                    <div class="col-12">
                        <form id="mobile-search-form">
                            <div class="input-group">
                                <input type="text" class="form-control"
                                    placeholder="Procurar produtos..."
                                    value="<?php echo $search; ?>"
                                    id="mobile-search-input">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="products-container">
                    <div class="row">
                        <?php for ($i = 0; $i < 8; $i++): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card product-card h-100">
                                    <div class="product-img-container" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                        <div class="skeleton" style="width: 100%; height: 100%;"></div>
                                    </div>
                                    <div class="card-body">
                                        <div class="skeleton skeleton-title mb-2"></div>
                                        <div class="skeleton skeleton-text mb-2"></div>
                                        <div class="skeleton skeleton-text mb-3"></div>
                                        <div class="d-flex justify-content-between">
                                            <div class="skeleton" style="width: 60px; height: 24px;"></div>
                                            <div class="skeleton" style="width: 40px; height: 32px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <nav aria-label="Paginação de produtos" class="mt-5">
                    <ul class="pagination justify-content-center" id="pagination">
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filtersOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Filtros</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="mb-4">
            <h6 class="fw-bold mb-3">Categorias</h6>
            <div class="list-group list-group-flush">
                <a href="?p=produtos"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Todas as Categorias
                    <span class="badge bg-primary rounded-pill">10</span>
                </a>
                <a href="?p=produtos&categoria=1"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Sais e Temperos
                    <span class="badge bg-secondary rounded-pill">2</span>
                </a>
                <a href="?p=produtos&categoria=2"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Doces e Confeitaria
                    <span class="badge bg-secondary rounded-pill">2</span>
                </a>
                <a href="?p=produtos&categoria=3"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Conservas e Compotas
                    <span class="badge bg-secondary rounded-pill">2</span>
                </a>
                <a href="?p=produtos&categoria=4"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Licores e Bebidas
                    <span class="badge bg-secondary rounded-pill">2</span>
                </a>
                <a href="?p=produtos&categoria=5"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-bs-dismiss="offcanvas">
                    Kits e Presentes
                    <span class="badge bg-secondary rounded-pill">2</span>
                </a>
            </div>
        </div>

        <button class="btn btn-primary w-100" data-bs-dismiss="offcanvas">
            Aplicar Filtros
        </button>
    </div>
</div>

<script>
    window.categoria_id = <?php echo $categoria_id; ?>;
    window.search = '<?php echo addslashes($search); ?>';
</script>
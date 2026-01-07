<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$limit = 15;
$offset = ($pagina - 1) * $limit;

$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : 'all';
$stock = isset($_GET['stock']) ? $_GET['stock'] : 'all';

try {
    $where = [];
    $params = [];

    if ($pesquisa) {
        $where[] = "p.nome LIKE :pesquisa";
        $params[':pesquisa'] = "%{$pesquisa}%";
    }

    if ($categoria !== 'all') {
        $where[] = "p.id_categoria = :categoria";
        $params[':categoria'] = $categoria;
    }

    if ($stock === 'disponivel') {
        $where[] = "p.quantidade > p.quantidade_minima";
    } elseif ($stock === 'baixo') {
        $where[] = "p.quantidade <= p.quantidade_minima AND p.quantidade > 0";
    } elseif ($stock === 'esgotado') {
        $where[] = "p.quantidade = 0";
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $countQuery = "SELECT COUNT(*) FROM produtos p {$whereClause}";
    $stmt = $db->prepare($countQuery);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $total = $stmt->fetchColumn();
    $total_paginas = ceil($total / $limit);

    $query = "SELECT 
                p.id,
                p.nome,
                p.descricao_curta,
                p.descricao_longa,
                p.preco,
                p.preco_promocional,
                p.quantidade,
                p.quantidade_minima,
                p.unidade_medida,
                p.peso,
                p.imagem_principal,
                p.destaque,
                p.mais_vendido,
                p.disponivel,
                p.id_categoria,
                c.nome as categoria_nome
              FROM produtos p
              LEFT JOIN categorias c ON p.id_categoria = c.id
              {$whereClause}
              ORDER BY p.nome ASC
              LIMIT :limit OFFSET :offset";

    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $categoriasStmt = $db->prepare("SELECT id, nome FROM categorias ORDER BY nome");
    $categoriasStmt->execute();
    $categorias = $categoriasStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $produtos,
        'categorias' => $categorias,
        'total' => $total,
        'pagina_atual' => $pagina,
        'total_paginas' => $total_paginas,
        'limit' => $limit
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar produtos: ' . $e->getMessage()
    ]);
}

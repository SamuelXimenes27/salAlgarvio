<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $categoria = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;
    $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
    $limite = isset($_GET['limite']) ? intval($_GET['limite']) : 12;
    $sort = $_GET['sort'] ?? 'nome_asc';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $offset = ($pagina - 1) * $limite;

    switch ($sort) {
        case 'nome_desc':
            $order_by = 'p.nome DESC';
            break;
        case 'preco_asc':
            $order_by = 'p.preco ASC';
            break;
        case 'preco_desc':
            $order_by = 'p.preco DESC';
            break;
        case 'mais_vendidos':
            $order_by = 'p.mais_vendido DESC, p.nome ASC';
            break;
        case 'novos':
            $order_by = 'p.data_criacao DESC';
            break;
        default:
            $order_by = 'p.nome ASC';
            break;
    }

    $where = "WHERE p.disponivel = 1";
    $params = [];

    if ($categoria > 0) {
        $where .= " AND p.id_categoria = :categoria";
        $params[':categoria'] = $categoria;
    }

    if (!empty($search)) {
        $where .= " AND (p.nome LIKE :search OR p.descricao_curta LIKE :search)";
        $params[':search'] = "%$search%";
    }

    $count_query = "SELECT COUNT(*) as total 
                    FROM produtos p 
                    JOIN categorias c ON p.id_categoria = c.id 
                    $where";

    $stmt_count = $db->prepare($count_query);
    foreach ($params as $key => $value) {
        $stmt_count->bindValue($key, $value);
    }
    $stmt_count->execute();
    $total_row = $stmt_count->fetch(PDO::FETCH_ASSOC);
    $total = $total_row['total'];

    $query = "SELECT p.*, c.nome as categoria_nome 
              FROM produtos p 
              JOIN categorias c ON p.id_categoria = c.id 
              $where 
              ORDER BY $order_by 
              LIMIT :limite OFFSET :offset";

    $stmt = $db->prepare($query);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $stock_status = 'em_stock';
        if ($row['quantidade'] == 0) {
            $stock_status = 'esgotado';
        } elseif ($row['quantidade'] <= $row['quantidade_minima']) {
            $stock_status = 'poucas_unidades';
        }

        $products[] = [
            'id' => $row['id'],
            'nome' => $row['nome'],
            'descricao_curta' => $row['descricao_curta'],
            'preco' => (float)$row['preco'],
            'preco_promocional' => $row['preco_promocional'] ? (float)$row['preco_promocional'] : null,
            'quantidade' => (int)$row['quantidade'],
            'quantidade_minima' => (int)$row['quantidade_minima'],
            'imagem_principal' => $row['imagem_principal'],
            'categoria_nome' => $row['categoria_nome'],
            'stock_status' => $stock_status,
            'mais_vendido' => (bool)$row['mais_vendido'],
            'data_criacao' => $row['data_criacao'],
            'origem' => $row['origem']
        ];
    }

    $total_paginas = ceil($total / $limite);

    echo json_encode([
        'success' => true,
        'products' => $products,
        'total' => $total,
        'pagina' => $pagina,
        'total_paginas' => $total_paginas,
        'limite' => $limite
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

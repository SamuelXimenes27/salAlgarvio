<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $categoria_id = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;

    $query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN quantidade > 0 THEN 1 ELSE 0 END) as em_stock,
                SUM(CASE WHEN quantidade = 0 THEN 1 ELSE 0 END) as esgotados,
                SUM(CASE WHEN quantidade > 0 AND quantidade <= quantidade_minima THEN 1 ELSE 0 END) as poucas_unidades
              FROM produtos 
              WHERE disponivel = 1";

    $params = [];

    if ($categoria_id > 0) {
        $query .= " AND id_categoria = :categoria_id";
        $params[':categoria_id'] = $categoria_id;
    }

    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();

    $counts = $stmt->fetch(PDO::FETCH_ASSOC);

    $query_categorias = "SELECT c.id, COUNT(p.id) as total 
                         FROM categorias c 
                         LEFT JOIN produtos p ON c.id = p.id_categoria AND p.disponivel = 1 
                         WHERE c.ativa = 1 
                         GROUP BY c.id";

    $stmt_categorias = $db->prepare($query_categorias);
    $stmt_categorias->execute();

    $categoria_counts = [];
    while ($row = $stmt_categorias->fetch(PDO::FETCH_ASSOC)) {
        $categoria_counts[$row['id']] = (int)$row['total'];
    }

    echo json_encode([
        'success' => true,
        'counts' => $counts,
        'categoria_counts' => $categoria_counts
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

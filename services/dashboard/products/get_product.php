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

try {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
        exit;
    }

    $id = (int)$_GET['id'];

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
                p.disponivel,
                p.destaque,
                p.mais_vendido,
                p.id_categoria
              FROM produtos p
              WHERE p.id = :id";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'data' => $produto
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar produto: ' . $e->getMessage()
    ]);
}

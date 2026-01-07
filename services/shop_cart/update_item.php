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
    $data = json_decode(file_get_contents('php://input'), true);

    $product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;

    if ($product_id <= 0 || $quantity <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }

    $query = "SELECT quantidade FROM produtos WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
        exit;
    }

    if ($quantity > $product['quantidade']) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Stock insuficiente']);
        exit;
    }

    if (!isset($_SESSION['carrinho'][$product_id])) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Item não encontrado no carrinho']);
        exit;
    }

    $_SESSION['carrinho'][$product_id]['quantidade'] = $quantity;

    echo json_encode([
        'success' => true,
        'message' => 'Quantidade atualizada'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

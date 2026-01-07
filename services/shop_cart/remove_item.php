<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $data = json_decode(file_get_contents('php://input'), true);

    $product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;

    if ($product_id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        exit;
    }

    if (isset($_SESSION['carrinho'][$product_id])) {
        unset($_SESSION['carrinho'][$product_id]);
    }

    $count = 0;
    if (isset($_SESSION['carrinho'])) {
        foreach ($_SESSION['carrinho'] as $item) {
            $count += $item['quantidade'];
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Produto removido',
        'count' => $count
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

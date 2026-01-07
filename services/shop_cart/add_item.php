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
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $json_input = file_get_contents('php://input');
        $data = json_decode($json_input, true);

        if ($data === null && !empty($_POST)) {
            $data = $_POST;
        }

        $product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;
        $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;

        if ($product_id <= 0 || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
            exit;
        }

        $query = "SELECT id, nome, preco, quantidade, imagem_principal 
                  FROM produtos 
                  WHERE id = :id AND disponivel = 1";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() == 0) {
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
            exit;
        }

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product['quantidade'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Stock insuficiente']);
            exit;
        }

        $cart = $_SESSION['carrinho'] ?? [];
        if (array_values($cart) === $cart) {
            $normalized = [];
            foreach ($cart as $entry) {
                if (isset($entry['id'])) {
                    $normalized[(int)$entry['id']] = $entry;
                }
            }
            $cart = $normalized;
        }

        if (isset($cart[$product_id])) {
            $newQuantity = $cart[$product_id]['quantidade'] + $quantity;
            if ($newQuantity > $product['quantidade']) {
                echo json_encode(['success' => false, 'message' => 'Stock máximo atingido']);
                exit;
            }
            $cart[$product_id]['quantidade'] = $newQuantity;
        } else {
            $cart[$product_id] = [
                'id' => $product_id,
                'nome' => $product['nome'],
                'preco' => (float)$product['preco'],
                'quantidade' => $quantity,
                'imagem' => $product['imagem_principal'],
                'adicionado_em' => date('Y-m-d H:i:s')
            ];
        }

        $_SESSION['carrinho'] = $cart;

        $total_count = array_reduce($cart, function ($sum, $item) {
            return $sum + (int)($item['quantidade'] ?? 0);
        }, 0);

        echo json_encode([
            'success' => true,
            'message' => 'Produto adicionado ao carrinho',
            'count' => $total_count,
            'product' => [
                'id' => $product_id,
                'nome' => $product['nome']
            ]
        ]);
    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

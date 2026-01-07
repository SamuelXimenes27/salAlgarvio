<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    echo json_encode(['success' => true, 'items' => [], 'total' => 0]);
    exit;
}

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $items = [];
    $total = 0;

    $valid_items = [];

    $cart = $_SESSION['carrinho'];
    if (array_values($cart) === $cart) {
        $normalized = [];
        foreach ($cart as $entry) {
            if (isset($entry['id'])) {
                $normalized[(int)$entry['id']] = $entry;
            }
        }
        $cart = $normalized;
    }

    foreach ($cart as $item) {
        if (!isset($item['id']) || !isset($item['quantidade'])) {
            continue;
        }

        if (!isset($item['nome']) || !isset($item['preco'])) {
            $query = "SELECT nome, preco, imagem_principal FROM produtos WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindValue(':id', $item['id'], PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $product = $stmt->fetch(PDO::FETCH_ASSOC);

                $item['nome'] = $product['nome'] ?? 'Produto sem nome';
                $item['preco'] = (float)($product['preco'] ?? 0);
                $item['imagem'] = $product['imagem_principal'] ?? null;
            } else {
                continue;
            }
        }

        $item_total = $item['preco'] * $item['quantidade'];
        $total += $item_total;

        $items[] = [
            'id' => $item['id'],
            'nome' => $item['nome'],
            'preco' => (float)$item['preco'],
            'quantidade' => (int)$item['quantidade'],
            'imagem' => $item['imagem'] ?? null
        ];

        $valid_items[] = $item;
    }

    $_SESSION['carrinho'] = [];
    foreach ($valid_items as $vi) {
        $_SESSION['carrinho'][(int)$vi['id']] = $vi;
    }

    echo json_encode([
        'success' => true,
        'items' => $items,
        'total' => $total
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

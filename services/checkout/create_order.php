<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');


require_once '../../config/database.php';

if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Carrinho vazio']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $required_fields = ['nome', 'email', 'data_nascimento', 'telefone', 'morada', 'cidade', 'codigo_postal'];

    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Campo obrigatório faltando: ' . $field]);
            exit;
        }
    }

    $birth_date = new DateTime($_POST['data_nascimento']);
    $today = new DateTime();
    $age = $today->diff($birth_date)->y;

    if ($age < 18) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Deve ter 18 anos ou mais para realizar a compra']);
        exit;
    }

    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email inválido']);
        exit;
    }

    $subtotal = 0;
    $items = [];

    foreach ($_SESSION['carrinho'] as $item) {
        $query = "SELECT quantidade, preco, nome FROM produtos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $item['id'], PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado: ID ' . $item['id']]);
            exit;
        }

        if ($product['quantidade'] < $item['quantidade']) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Stock insuficiente para: ' . ($product['nome'] ?? 'Produto') .
                    ' (Disponível: ' . $product['quantidade'] . ', Pedido: ' . $item['quantidade'] . ')'
            ]);
            exit;
        }

        $item_total = $product['preco'] * $item['quantidade'];
        $subtotal += $item_total;

        $items[] = [
            'id' => $item['id'],
            'nome' => $product['nome'],
            'preco' => $product['preco'],
            'quantidade' => $item['quantidade'],
            'total' => $item_total
        ];
    }

    $metodo_envio = $_POST['metodo_envio'] ?? 'ctt';
    $custo_envio = 2.50;

    if ($metodo_envio === 'transportadora') {
        $custo_envio = 4.50;
    } elseif ($metodo_envio === 'recolha') {
        $custo_envio = 0;
    }

    $total = $subtotal + $custo_envio;

    $numero_encomenda = 'SA-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

    $query = "INSERT INTO encomendas (
                numero_encomenda, nome_cliente, email, data_nascimento, nif,
                morada, cidade, codigo_postal, telefone, observacoes,
                metodo_envio, custo_envio, metodo_pagamento,
                subtotal, iva, total, estado
              ) VALUES (
                :numero_encomenda, :nome_cliente, :email, :data_nascimento, :nif,
                :morada, :cidade, :codigo_postal, :telefone, :observacoes,
                :metodo_envio, :custo_envio, :metodo_pagamento,
                :subtotal, :iva, :total, 'pendente'
              )";

    $stmt = $db->prepare($query);

    $iva = $subtotal * 0.23;

    $stmt->bindValue(':numero_encomenda', $numero_encomenda);
    $stmt->bindValue(':nome_cliente', $_POST['nome']);
    $stmt->bindValue(':email', $_POST['email']);
    $stmt->bindValue(':data_nascimento', $_POST['data_nascimento']);
    $stmt->bindValue(':nif', $_POST['nif'] ?? null);
    $stmt->bindValue(':morada', $_POST['morada']);
    $stmt->bindValue(':cidade', $_POST['cidade']);
    $stmt->bindValue(':codigo_postal', $_POST['codigo_postal']);
    $stmt->bindValue(':telefone', $_POST['telefone']);
    $stmt->bindValue(':observacoes', $_POST['observacoes'] ?? null);
    $stmt->bindValue(':metodo_envio', $metodo_envio);
    $stmt->bindValue(':custo_envio', $custo_envio);
    $stmt->bindValue(':metodo_pagamento', $_POST['metodo_pagamento'] ?? 'mbway');
    $stmt->bindValue(':subtotal', $subtotal);
    $stmt->bindValue(':iva', $iva);
    $stmt->bindValue(':total', $total);

    $stmt->execute();
    $order_id = $db->lastInsertId();

    foreach ($items as $item) {
        $query_item = "INSERT INTO encomenda_produtos (
                        id_encomenda, id_produto, quantidade, preco_unitario, 
                        preco_total, nome_produto
                      ) VALUES (
                        :id_encomenda, :id_produto, :quantidade, :preco_unitario,
                        :preco_total, :nome_produto
                      )";

        $stmt_item = $db->prepare($query_item);
        $stmt_item->bindValue(':id_encomenda', $order_id);
        $stmt_item->bindValue(':id_produto', $item['id']);
        $stmt_item->bindValue(':quantidade', $item['quantidade']);
        $stmt_item->bindValue(':preco_unitario', $item['preco']);
        $stmt_item->bindValue(':preco_total', $item['total']);
        $stmt_item->bindValue(':nome_produto', $item['nome']);
        $stmt_item->execute();

        $query_update = "UPDATE produtos SET quantidade = quantidade - :quantidade WHERE id = :id";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->bindValue(':quantidade', $item['quantidade']);
        $stmt_update->bindValue(':id', $item['id']);
        $stmt_update->execute();
    }

    unset($_SESSION['carrinho']);

    echo json_encode([
        'success' => true,
        'message' => 'Encomenda criada com sucesso',
        'order_id' => $order_id,
        'order_number' => $numero_encomenda,
        'total' => $total
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao processar encomenda: ' . $e->getMessage()
    ]);
}

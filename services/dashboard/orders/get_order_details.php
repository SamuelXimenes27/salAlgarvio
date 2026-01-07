<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';

    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

$id = (int)$_GET['id'];

try {
    $isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

    $query = "SELECT 
                                    e.id,
                                    e.numero_encomenda,
                                    e.nome_cliente,
                                    e.email,
                                    e.telefone,
                                    e.data_nascimento,
                                    e.nif,
                                    e.morada,
                                    e.cidade,
                                    e.codigo_postal,
                                    e.observacoes,
                                    e.metodo_envio,
                                    e.custo_envio,
                                    e.endereco_envio,
                                    e.metodo_pagamento,
                                    e.pagamento_confirmado,
                                    e.referencia_pagamento,
                                    e.subtotal,
                                    e.iva,
                                    e.total,
                                    e.estado,
                                    e.data_encomenda,
                                    e.data_alteracao
                                FROM encomendas e
                                WHERE e.id = :id";

    if (!$isAdmin) {
            $query .= " AND (e.id_utilizador = :uid OR (e.id_utilizador IS NULL AND e.email = :uemail))";
    }

    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    if (!$isAdmin) {
        $stmt->bindValue(':uid', (int)$_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->bindValue(':uemail', $_SESSION['user_email'] ?? '');
    }
    $stmt->execute();

    $encomenda = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$encomenda) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Encomenda não encontrada']);
        exit;
    }

    $query = "SELECT 
                id,
                id_produto,
                nome_produto,
                quantidade,
                preco_unitario,
                preco_total
              FROM encomenda_produtos
              WHERE id_encomenda = :id_encomenda
              ORDER BY id";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':id_encomenda', $id, PDO::PARAM_INT);
    $stmt->execute();

    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'encomenda' => $encomenda,
        'produtos' => $produtos
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

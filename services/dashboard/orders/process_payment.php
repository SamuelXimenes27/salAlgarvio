<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id = $_POST['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'] ?? '';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID da encomenda não fornecido']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT id, estado, numero_encomenda FROM encomendas
              WHERE id = :id AND (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':email', $user_email);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'Encomenda não encontrada']);
        exit;
    }

    $encomenda = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($encomenda['estado'] !== 'pendente') {
        echo json_encode(['success' => false, 'message' => 'Esta encomenda não pode ser paga (status: ' . ucfirst($encomenda['estado']) . ')']);
        exit;
    }

    $update_query = "UPDATE encomendas SET estado = 'pago', pagamento_confirmado = 1, data_pagamento = NOW() WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':id', $id);

    if ($update_stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Pagamento confirmado com sucesso!',
            'numero_encomenda' => $encomenda['numero_encomenda']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao processar o pagamento']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao processar pagamento: ' . $e->getMessage()]);
}

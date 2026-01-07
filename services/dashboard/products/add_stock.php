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
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id']) || !isset($data['quantidade'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
        exit;
    }

    $id = (int)$data['id'];
    $quantidade = (int)$data['quantidade'];

    if ($quantidade <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Quantidade deve ser maior que zero']);
        exit;
    }

    $checkQuery = "SELECT quantidade FROM produtos WHERE id = :id";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindValue(':id', $id, PDO::PARAM_INT);
    $checkStmt->execute();

    if ($checkStmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
        exit;
    }

    $updateQuery = "UPDATE produtos SET quantidade = quantidade + :quantidade WHERE id = :id";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindValue(':id', $id, PDO::PARAM_INT);
    $updateStmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);

    if ($updateStmt->execute()) {
        $checkStmt->execute();
        $novoEstoque = $checkStmt->fetchColumn();

        echo json_encode([
            'success' => true,
            'message' => 'Estoque atualizado com sucesso',
            'novo_estoque' => $novoEstoque
        ]);
    } else {
        throw new Exception('Erro ao atualizar estoque');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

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

    if (!isset($data['id']) || !isset($data['estado'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
        exit;
    }

    $id = (int)$data['id'];
    $estado = $data['estado'];
    $observacoes = isset($data['observacoes']) ? trim($data['observacoes']) : '';

    $estados_validos = ['pendente', 'pago', 'enviada', 'entregue', 'cancelada'];
    if (!in_array($estado, $estados_validos)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Estado inválido']);
        exit;
    }

    $checkQuery = "SELECT id, estado FROM encomendas WHERE id = :id";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindValue(':id', $id, PDO::PARAM_INT);
    $checkStmt->execute();

    if ($checkStmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Encomenda não encontrada']);
        exit;
    }

    $updateQuery = "UPDATE encomendas SET estado = :estado WHERE id = :id";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindValue(':id', $id, PDO::PARAM_INT);
    $updateStmt->bindValue(':estado', $estado);

    if ($updateStmt->execute()) {
        if ($estado === 'pago') {
            $confirmQuery = "UPDATE encomendas SET pagamento_confirmado = 1 WHERE id = :id";
            $confirmStmt = $db->prepare($confirmQuery);
            $confirmStmt->bindValue(':id', $id, PDO::PARAM_INT);
            $confirmStmt->execute();
        }

        echo json_encode([
            'success' => true,
            'message' => 'Estado atualizado com sucesso'
        ]);
    } else {
        throw new Exception('Erro ao atualizar estado');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

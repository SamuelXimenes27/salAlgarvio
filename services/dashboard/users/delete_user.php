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

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

if ($id === (int)($_SESSION['user_id'] ?? 0)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Não é possível excluir o próprio utilizador logado']);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';

    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("DELETE FROM utilizadores WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Utilizador não encontrado']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Utilizador excluído com sucesso']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir utilizador: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

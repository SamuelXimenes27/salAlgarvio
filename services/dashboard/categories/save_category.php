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

try {
    require_once __DIR__ . '/../../../config/database.php';

    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : null;
$imagem = isset($_POST['imagem']) ? trim($_POST['imagem']) : null;
$ordem = isset($_POST['ordem']) ? (int)$_POST['ordem'] : 0;
$ativa = isset($_POST['ativa']) ? 1 : 0;

if (empty($nome)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nome é obrigatório']);
    exit;
}

try {
    if ($id === 0) {
        $query = "INSERT INTO categorias (nome, descricao, imagem, ordem, ativa) 
                  VALUES (:nome, :descricao, :imagem, :ordem, :ativa)";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':imagem', $imagem);
        $stmt->bindValue(':ordem', $ordem, PDO::PARAM_INT);
        $stmt->bindValue(':ativa', $ativa, PDO::PARAM_INT);
        $stmt->execute();

        $id = $db->lastInsertId();
        $mensagem = 'Categoria criada com sucesso';
    } else {
        $query = "UPDATE categorias 
                  SET nome = :nome, descricao = :descricao, imagem = :imagem, ordem = :ordem, ativa = :ativa
                  WHERE id = :id";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':imagem', $imagem);
        $stmt->bindValue(':ordem', $ordem, PDO::PARAM_INT);
        $stmt->bindValue(':ativa', $ativa, PDO::PARAM_INT);
        $stmt->execute();

        $mensagem = 'Categoria atualizada com sucesso';
    }

    echo json_encode([
        'success' => true,
        'message' => $mensagem,
        'id' => $id
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar categoria: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

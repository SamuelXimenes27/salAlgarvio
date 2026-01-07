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
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$tipo = isset($_POST['tipo']) ? $_POST['tipo'] : 'cliente';
$telefone = isset($_POST['telefone']) ? trim($_POST['telefone']) : null;
$password = isset($_POST['password']) ? $_POST['password'] : '';
$ativo = isset($_POST['ativo']) ? 1 : 0;

if (empty($nome) || empty($email) || empty($username)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nome, email e username são obrigatórios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email inválido']);
    exit;
}

if (!in_array($tipo, ['cliente', 'admin'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Tipo inválido']);
    exit;
}

if ($id === 0 && empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password é obrigatória para novo utilizador']);
    exit;
}

if (!empty($password) && strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password deve ter pelo menos 6 caracteres']);
    exit;
}

try {
    require_once __DIR__ . '/../../../config/database.php';

    $database = new Database();
    $db = $database->getConnection();

    $dupEmail = $db->prepare("SELECT id FROM utilizadores WHERE email = :email AND id != :id");
    $dupEmail->bindValue(':email', $email);
    $dupEmail->bindValue(':id', $id, PDO::PARAM_INT);
    $dupEmail->execute();
    if ($dupEmail->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Este email já está em uso']);
        exit;
    }

    $dupUsername = $db->prepare("SELECT id FROM utilizadores WHERE username = :username AND id != :id");
    $dupUsername->bindValue(':username', $username);
    $dupUsername->bindValue(':id', $id, PDO::PARAM_INT);
    $dupUsername->execute();
    if ($dupUsername->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Este username já está em uso']);
        exit;
    }

    if ($id === 0) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO utilizadores (nome_completo, email, username, password_hash, tipo, telefone, ativo, data_registo) 
              VALUES (:nome, :email, :username, :password_hash, :tipo, :telefone, :ativo, NOW())";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':password_hash', $password_hash);
        $stmt->bindValue(':tipo', $tipo);
        $stmt->bindValue(':telefone', $telefone);
        $stmt->bindValue(':ativo', $ativo, PDO::PARAM_INT);
        $stmt->execute();

        $mensagem = 'Utilizador criado com sucesso';
    } else {
        $baseQuery = "UPDATE utilizadores 
                  SET nome_completo = :nome, email = :email, username = :username, tipo = :tipo, telefone = :telefone, ativo = :ativo";

        $params = [
            ':nome' => $nome,
            ':email' => $email,
            ':username' => $username,
            ':tipo' => $tipo,
            ':telefone' => $telefone,
            ':ativo' => $ativo,
            ':id' => $id
        ];

        if (!empty($password)) {
            $baseQuery .= ", password_hash = :password_hash";
            $params[':password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $baseQuery .= " WHERE id = :id";

        $stmt = $db->prepare($baseQuery);
        foreach ($params as $key => $value) {
            if ($key === ':ativo' || $key === ':id') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }
        $stmt->execute();

        $mensagem = 'Utilizador atualizado com sucesso';
    }

    echo json_encode(['success' => true, 'message' => $mensagem]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar utilizador: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

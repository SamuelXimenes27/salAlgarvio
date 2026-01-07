<?php
session_start();
require_once '../config/database.php';

if ($_POST && isset($_SESSION['user_id'])) {
    $database = new Database();
    $db = $database->getConnection();

    $user_id = $_SESSION['user_id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];
    $morada = $_POST['morada'];
    $cidade = $_POST['cidade'];
    $codigo_postal = $_POST['codigo_postal'];
    $new_password = $_POST['password'];

    if (!empty($data_nascimento)) {
        $birthDate = new DateTime($data_nascimento);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        if ($age < 18) {
            echo json_encode(['status' => 'error', 'message' => 'Você deve ter pelo menos 18 anos para fazer uma compra.']);
            exit;
        }
    }

    error_log("Update profile attempt - User: $user_id, Nome: $nome");

    try {
        if (!empty($new_password)) {
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE utilizadores SET nome_completo = :nome, email = :email, telefone = :telefone, data_nascimento = :data_nascimento, morada = :morada, cidade = :cidade, codigo_postal = :codigo_postal, password_hash = :password WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':password', $password_hash);
        } else {
            $query = "UPDATE utilizadores SET nome_completo = :nome, email = :email, telefone = :telefone, data_nascimento = :data_nascimento, morada = :morada, cidade = :cidade, codigo_postal = :codigo_postal WHERE id = :id";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':data_nascimento', $data_nascimento);
        $stmt->bindParam(':morada', $morada);
        $stmt->bindParam(':cidade', $cidade);
        $stmt->bindParam(':codigo_postal', $codigo_postal);
        $stmt->bindParam(':id', $user_id);

        if ($stmt->execute()) {
            $_SESSION['user_nome'] = $nome;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_telefone'] = $telefone;
            $_SESSION['user_data_nascimento'] = $data_nascimento;
            $_SESSION['user_morada'] = $morada;
            $_SESSION['user_cidade'] = $cidade;
            $_SESSION['user_codigo_postal'] = $codigo_postal;
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao executar query']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao atualizar perfil: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Dados inválidos ou utilizador não logado']);
}

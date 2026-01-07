<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (empty($nome) || empty($email) || empty($username) || empty($password)) {
        $errors[] = 'Todos os campos são obrigatórios.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'As senhas não coincidem.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'A senha deve ter pelo menos 6 caracteres.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email inválido.';
    }

    $checkUser = $db->prepare("SELECT id FROM utilizadores WHERE username = :username");
    $checkUser->bindParam(':username', $username);
    $checkUser->execute();

    if ($checkUser->rowCount() > 0) {
        $errors[] = 'Este nome de utilizador já está em uso.';
    }

    $checkEmail = $db->prepare("SELECT id FROM utilizadores WHERE email = :email");
    $checkEmail->bindParam(':email', $email);
    $checkEmail->execute();

    if ($checkEmail->rowCount() > 0) {
        $errors[] = 'Este email já está registado.';
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $query = "INSERT INTO utilizadores (nome_completo, email, username, password_hash, tipo, data_registo, ativo) 
                      VALUES (:nome, :email, :username, :password_hash, 'cliente', NOW(), 1)";

            $stmt = $db->prepare($query);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password_hash', $hashed_password);

            if ($stmt->execute()) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Conta criada com sucesso! Agora pode fazer login.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Erro ao criar conta. Tente novamente.'
                ]);
            }
        } catch (PDOException $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro na base de dados: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => implode('<br>', $errors)
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Método não permitido.'
    ]);
}

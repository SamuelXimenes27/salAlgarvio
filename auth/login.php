<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Por favor, preencha todos os campos.']);
        exit;
    }

    $query = "SELECT id, username, email, password_hash, nome_completo, tipo, data_nascimento, morada, cidade, codigo_postal, telefone 
              FROM utilizadores 
              WHERE username = :username AND ativo = 1";

    try {
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $row['password_hash'])) {
                $update_stmt = $db->prepare("UPDATE utilizadores SET ultimo_login = NOW() WHERE id = :id");
                $update_stmt->bindParam(':id', $row['id']);
                $update_stmt->execute();

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_username'] = $row['username'];
                $_SESSION['user_nome'] = $row['nome_completo'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_tipo'] = $row['tipo'];
                $_SESSION['user_telefone'] = $row['telefone'];
                $_SESSION['user_data_nascimento'] = $row['data_nascimento'];
                $_SESSION['user_morada'] = $row['morada'];
                $_SESSION['user_cidade'] = $row['cidade'];
                $_SESSION['user_codigo_postal'] = $row['codigo_postal'];
                $_SESSION['is_admin'] = ($row['tipo'] === 'admin');

                $redirect = ($row['tipo'] === 'admin') ? 'index.php?p=admin-dashboard' : 'index.php';
                $tipo = ($row['tipo'] === 'admin') ? 'admin' : 'cliente';

                echo json_encode([
                    'status' => 'success',
                    'tipo' => $tipo,
                    'redirect' => $redirect
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Password incorreta.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Utilizador não encontrado ou conta inativa.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erro na base de dados: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método não permitido.']);
}

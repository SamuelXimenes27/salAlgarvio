<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();

$user_stats = [];
$user_id = $_SESSION['user_id'] ?? 0;
$user_email = $_SESSION['user_email'] ?? '';

$query = "SELECT COUNT(*) as total FROM encomendas WHERE (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':email', $user_email);
$stmt->execute();
$user_stats['total_encomendas'] = (int)$stmt->fetchColumn();

$query = "SELECT MAX(data_encomenda) as ultima FROM encomendas WHERE (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':email', $user_email);
$stmt->execute();
$ultima = $stmt->fetchColumn();
$user_stats['ultima_encomenda'] = $ultima ? date('d/m/Y', strtotime($ultima)) : 'Nenhuma';

$query = "SELECT COALESCE(SUM(total), 0) as total FROM encomendas WHERE (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':email', $user_email);
$stmt->execute();
$user_stats['total_gasto'] = $stmt->fetchColumn();


$query = "SELECT data_registo FROM utilizadores WHERE id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$data_registo = $stmt->fetchColumn();
$user_stats['data_registo'] = date('d/m/Y', strtotime($data_registo));

$query = "SELECT e.*, 
          (SELECT COUNT(*) FROM encomenda_produtos WHERE id_encomenda = e.id) as total_itens
          FROM encomendas e 
          WHERE (e.id_utilizador = :user_id OR (e.id_utilizador IS NULL AND e.email = :email))
          ORDER BY e.data_encomenda DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':email', $user_email);
$stmt->execute();
$minhas_encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

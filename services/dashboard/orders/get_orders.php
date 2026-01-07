<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['error' => 'Não autenticado']));
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'] ?? '';

$search = $_GET['search'] ?? '';
$periodo = $_GET['periodo'] ?? 'all';
$estado = $_GET['estado'] ?? 'all';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$where = "WHERE (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
$params = [':user_id' => $user_id, ':email' => $user_email];

if ($periodo != 'all') {
    $date_condition = '';
    switch ($periodo) {
        case 'today':
            $date_condition = "DATE(data_encomenda) = CURDATE()";
            break;
        case 'week':
            $date_condition = "data_encomenda >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            break;
        case 'month':
            $date_condition = "data_encomenda >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            break;
        case 'year':
            $date_condition = "YEAR(data_encomenda) = YEAR(CURDATE())";
            break;
    }
    if ($date_condition) {
        $where .= " AND $date_condition";
    }
}

if ($estado != 'all') {
    $where .= " AND estado = :estado";
    $params[':estado'] = $estado;
}

if (!empty($search)) {
    $where .= " AND (numero_encomenda LIKE :search OR nome_cliente LIKE :search)";
    $params[':search'] = "%$search%";
}

$count_query = "SELECT COUNT(*) as total FROM encomendas $where";
$stmt = $db->prepare($count_query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$total_encomendas = $stmt->fetchColumn();
$total_paginas = ceil($total_encomendas / $limit);

$query = "SELECT e.*, 
                 COALESCE(SUM(ep.quantidade), 0) as total_itens
          FROM encomendas e 
          LEFT JOIN encomenda_produtos ep ON e.id = ep.id_encomenda
          $where 
          GROUP BY e.id
          ORDER BY data_encomenda DESC 
          LIMIT :limit OFFSET :offset";

try {
    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro na query de encomendas: " . $e->getMessage());
    $encomendas = [];
}

$total_query = "SELECT COALESCE(SUM(total), 0) as total FROM encomendas WHERE (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
$stmt = $db->prepare($total_query);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':email', $user_email);
$stmt->execute();
$total_gasto = $stmt->fetchColumn();

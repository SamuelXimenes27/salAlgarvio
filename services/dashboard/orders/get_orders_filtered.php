<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit;
}


$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'] ?? '';
$periodo = $_GET['periodo'] ?? 'all';
$estado = $_GET['estado'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    $query = "SELECT e.*, 
                COALESCE(SUM(ep.quantidade), 0) as total_itens
            FROM encomendas e
            LEFT JOIN encomenda_produtos ep ON e.id = ep.id_encomenda
            WHERE (e.id_utilizador = :user_id OR (e.id_utilizador IS NULL AND e.email = :email))";

    $params = [':user_id' => $user_id, ':email' => $user_email];

    if ($periodo !== 'all') {
        switch ($periodo) {
            case 'today':
                $query .= " AND DATE(e.data_encomenda) = CURDATE()";
                break;
            case 'week':
                $query .= " AND e.data_encomenda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                break;
            case 'month':
                $query .= " AND MONTH(e.data_encomenda) = MONTH(CURDATE()) 
                            AND YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
            case 'year':
                $query .= " AND YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
        }
    }

    if ($estado !== 'all') {
        $query .= " AND e.estado = :estado";
        $params[':estado'] = $estado;
    }

    if (!empty($search)) {
        $query .= " AND (e.numero_encomenda LIKE :search OR e.id LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    $countWhere = "WHERE (e.id_utilizador = :user_id OR (e.id_utilizador IS NULL AND e.email = :email))";

    if ($periodo !== 'all') {
        switch ($periodo) {
            case 'today':
                $countWhere .= " AND DATE(e.data_encomenda) = CURDATE()";
                break;
            case 'week':
                $countWhere .= " AND e.data_encomenda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                break;
            case 'month':
                $countWhere .= " AND MONTH(e.data_encomenda) = MONTH(CURDATE()) AND YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
            case 'year':
                $countWhere .= " AND YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
        }
    }

    if ($estado !== 'all') {
        $countWhere .= " AND e.estado = :estado";
    }

    if (!empty($search)) {
        $countWhere .= " AND (e.numero_encomenda LIKE :search OR e.id LIKE :search)";
    }

    $countQuery = "SELECT COUNT(*) as total FROM encomendas e " . $countWhere;
    $stmtCount = $db->prepare($countQuery);
    foreach ($params as $key => $value) {
        $stmtCount->bindValue($key, $value);
    }
    $stmtCount->execute();
    $countRow = $stmtCount->fetch(PDO::FETCH_ASSOC);
    $total = isset($countRow['total']) ? (int)$countRow['total'] : 0;

    $query .= " GROUP BY e.id
               ORDER BY e.data_encomenda DESC
               LIMIT :limit OFFSET :offset";

    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total_paginas = ceil($total / $limit);

    echo json_encode([
        'success' => true,
        'data' => $encomendas,
        'total' => $total,
        'pagina_atual' => $page,
        'total_paginas' => $total_paginas,
        'limit' => $limit
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

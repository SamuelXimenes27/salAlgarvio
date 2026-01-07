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

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$limit = 15;
$offset = ($pagina - 1) * $limit;

$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : 'all';

try {
    $where = [];
    $params = [];

    if ($pesquisa) {
        $where[] = "(c.nome LIKE :pesquisa OR c.descricao LIKE :pesquisa)";
        $params[':pesquisa'] = "%{$pesquisa}%";
    }

    if ($status !== 'all') {
        if ($status === 'ativa') {
            $where[] = "c.ativa = 1";
        } else {
            $where[] = "c.ativa = 0";
        }
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $countQuery = "SELECT COUNT(*) FROM categorias c {$whereClause}";
    $stmt = $db->prepare($countQuery);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $total = $stmt->fetchColumn();
    $total_paginas = ceil($total / $limit);

    $query = "SELECT 
                c.id,
                c.nome,
                c.descricao,
                c.imagem,
                c.ordem,
                c.ativa
              FROM categorias c
              {$whereClause}
              ORDER BY c.ordem ASC, c.nome ASC
              LIMIT :limit OFFSET :offset";

    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $categorias,
        'total' => $total,
        'pagina_atual' => $pagina,
        'total_paginas' => $total_paginas,
        'limit' => $limit
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

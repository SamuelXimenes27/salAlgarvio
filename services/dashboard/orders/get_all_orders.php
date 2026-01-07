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
$limit = 20;
$offset = ($pagina - 1) * $limit;

$pesquisa = isset($_GET['pesquisa']) ? trim($_GET['pesquisa']) : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : 'all';
$periodo = isset($_GET['periodo']) ? $_GET['periodo'] : 'all';
$pagamento = isset($_GET['pagamento']) ? $_GET['pagamento'] : 'all';

try {
    $where = [];
    $params = [];

    if ($pesquisa) {
        $where[] = "(e.numero_encomenda LIKE :pesquisa OR e.nome_cliente LIKE :pesquisa OR e.email LIKE :pesquisa)";
        $params[':pesquisa'] = "%{$pesquisa}%";
    }

    if ($estado !== 'all') {
        $where[] = "e.estado = :estado";
        $params[':estado'] = $estado;
    }

    if ($periodo !== 'all') {
        switch ($periodo) {
            case 'today':
                $where[] = "DATE(e.data_encomenda) = CURDATE()";
                break;
            case 'week':
                $where[] = "YEARWEEK(e.data_encomenda, 1) = YEARWEEK(CURDATE(), 1)";
                break;
            case 'month':
                $where[] = "MONTH(e.data_encomenda) = MONTH(CURDATE()) AND YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
            case 'year':
                $where[] = "YEAR(e.data_encomenda) = YEAR(CURDATE())";
                break;
        }
    }

    if ($pagamento !== 'all') {
        if ($pagamento === 'confirmado') {
            $where[] = "e.pagamento_confirmado = 1";
        } else {
            $where[] = "e.pagamento_confirmado = 0";
        }
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $countQuery = "SELECT COUNT(*) FROM encomendas e {$whereClause}";
    $stmt = $db->prepare($countQuery);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $total = $stmt->fetchColumn();
    $total_paginas = ceil($total / $limit);

    $query = "SELECT 
                e.id,
                e.numero_encomenda,
                e.id_utilizador,
                e.email,
                e.data_encomenda,
                e.total,
                e.estado,
                e.metodo_pagamento,
                e.pagamento_confirmado,
                e.nome_cliente,
                e.telefone,
                (SELECT COUNT(*) FROM encomenda_produtos WHERE id_encomenda = e.id) as total_itens
              FROM encomendas e
              {$whereClause}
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

    echo json_encode([
        'success' => true,
        'data' => $encomendas,
        'total' => $total,
        'pagina_atual' => $pagina,
        'total_paginas' => $total_paginas,
        'limit' => $limit
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage(),
        'error' => 'PDOException',
        'code' => $e->getCode(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => get_class($e),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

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
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'all';
$estado = isset($_GET['estado']) ? $_GET['estado'] : 'all';

try {
	$where = [];
	$params = [];

	if ($pesquisa) {
		$where[] = "(u.nome_completo LIKE :pesquisa OR u.email LIKE :pesquisa OR u.username LIKE :pesquisa)";
		$params[':pesquisa'] = "%{$pesquisa}%";
	}

	if ($tipo !== 'all') {
		$where[] = "u.tipo = :tipo";
		$params[':tipo'] = $tipo;
	}

	if ($estado !== 'all') {
		$where[] = $estado === 'ativo' ? "u.ativo = 1" : "u.ativo = 0";
	}

	$where[] = 'u.id != :current_id';
	$params[':current_id'] = (int)($_SESSION['user_id'] ?? 0);

	$whereClause = 'WHERE ' . implode(' AND ', $where);

	$countQuery = "SELECT COUNT(*) FROM utilizadores u {$whereClause}";
	$stmt = $db->prepare($countQuery);
	foreach ($params as $key => $value) {
		$stmt->bindValue($key, $value);
	}
	$stmt->execute();
	$total = $stmt->fetchColumn();
	$total_paginas = ceil($total / $limit);

	$query = "SELECT 
				u.id,
				u.nome_completo,
				u.email,
				u.username,
				u.tipo,
				u.ativo,
				u.data_registo,
				u.ultimo_login
			  FROM utilizadores u
			  {$whereClause}
			  ORDER BY u.data_registo DESC
			  LIMIT :limit OFFSET :offset";

	$stmt = $db->prepare($query);
	foreach ($params as $key => $value) {
		$stmt->bindValue($key, $value);
	}
	$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
	$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
	$stmt->execute();

	$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

	echo json_encode([
		'success' => true,
		'data' => $users,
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

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();

$stats = [];
$ultimas_encomendas = [];


try {

    $query = "SELECT COUNT(*) as total FROM encomendas";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_encomendas'] = isset($result['total']) ? (int)$result['total'] : 0;

    $query = "SELECT COUNT(*) as total FROM encomendas WHERE DATE(data_encomenda) = CURDATE()";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['encomendas_hoje'] = isset($result['total']) ? (int)$result['total'] : 0;

    $query = "SELECT COALESCE(SUM(total), 0) as total FROM encomendas WHERE estado IN ('pago', 'enviada', 'entregue', 'pendente')";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_faturado'] = number_format((float)$result['total'], 2, ',', '.');

    $query = "SELECT COUNT(*) as total FROM produtos";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_produtos'] = isset($result['total']) ? (int)$result['total'] : 0;

    $query = "SELECT COUNT(*) as total FROM produtos WHERE quantidade <= quantidade_minima";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['stock_baixo'] = isset($result['total']) ? (int)$result['total'] : 0;

    $query = "SELECT COUNT(*) as total FROM utilizadores WHERE tipo = 'cliente'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_utilizadores'] = isset($result['total']) ? (int)$result['total'] : 0;

    $query = "SELECT COUNT(*) as total FROM utilizadores WHERE tipo = 'cliente' AND (ultimo_login >= DATE_SUB(NOW(), INTERVAL 30 DAY) OR ultimo_login IS NULL)";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['utilizadores_ativos'] = isset($result['total']) ? (int)$result['total'] : 0;

        $query = "SELECT 
                                e.id, 
                                e.numero_encomenda, 
                                COALESCE(u.nome_completo, e.nome_cliente, 'Visitante') as nome_cliente,
                                COALESCE(u.email, e.email, '') as email_cliente,
                                e.data_encomenda, 
                                e.total, 
                                e.estado 
                            FROM encomendas e
                            LEFT JOIN utilizadores u ON e.id_utilizador = u.id
                            ORDER BY e.data_encomenda DESC 
                            LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $ultimas_encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $stats = [
        'total_encomendas' => 0,
        'encomendas_hoje' => 0,
        'total_faturado' => '0,00',
        'total_produtos' => 0,
        'stock_baixo' => 0,
        'total_utilizadores' => 0,
        'utilizadores_ativos' => 0
    ];
    $ultimas_encomendas = [];
}

<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

try {
    $query = "SELECT 
                c.id,
                c.nome,
                COUNT(p.id) as total_produtos
              FROM categorias c
              LEFT JOIN produtos p ON c.id = p.id_categoria
              WHERE c.ativa = 1
              GROUP BY c.id, c.nome
              ORDER BY c.ordem ASC, c.nome ASC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $categorias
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
?>

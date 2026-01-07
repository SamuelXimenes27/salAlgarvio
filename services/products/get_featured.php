<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT p.*, c.nome as categoria_nome 
              FROM produtos p 
              JOIN categorias c ON p.id_categoria = c.id 
              WHERE p.destaque = 1 AND p.disponivel = 1 AND p.quantidade > 0
              ORDER BY p.mais_vendido DESC, p.nome ASC 
              LIMIT 8";

    $stmt = $db->prepare($query);
    $stmt->execute();

    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $products[] = [
            'id' => $row['id'],
            'nome' => $row['nome'],
            'descricao_curta' => $row['descricao_curta'],
            'preco' => (float)$row['preco'],
            'imagem_principal' => $row['imagem_principal'],
            'quantidade' => (int)$row['quantidade'],
            'quantidade_minima' => (int)$row['quantidade_minima']
        ];
    }

    echo json_encode(['success' => true, 'products' => $products]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}

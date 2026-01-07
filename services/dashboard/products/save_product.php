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

require_once __DIR__ . '/../../../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['nome']) || !isset($data['preco']) || !isset($data['id_categoria'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
        exit;
    }

    $id = isset($data['id']) && $data['id'] ? (int)$data['id'] : null;
    $nome = trim($data['nome']);
    $descricao_curta = isset($data['descricao_curta']) ? trim($data['descricao_curta']) : null;
    $descricao_longa = isset($data['descricao_longa']) ? trim($data['descricao_longa']) : null;
    $id_categoria = (int)$data['id_categoria'];
    $preco = (float)$data['preco'];
    $preco_promocional = isset($data['preco_promocional']) && $data['preco_promocional'] ? (float)$data['preco_promocional'] : null;
    $quantidade = isset($data['quantidade']) ? (int)$data['quantidade'] : 0;
    $quantidade_minima = isset($data['quantidade_minima']) ? (int)$data['quantidade_minima'] : 5;
    $peso = isset($data['peso']) && $data['peso'] ? (float)$data['peso'] : null;
    $unidade_medida = isset($data['unidade_medida']) ? trim($data['unidade_medida']) : 'unidade';
    $disponivel = isset($data['disponivel']) ? (int)$data['disponivel'] : 1;
    $destaque = isset($data['destaque']) ? (int)$data['destaque'] : 0;
    $mais_vendido = isset($data['mais_vendido']) ? (int)$data['mais_vendido'] : 0;

    if (empty($nome)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nome do produto é obrigatório']);
        exit;
    }

    if ($id) {
        $query = "UPDATE produtos SET 
                    nome = :nome,
                    descricao_curta = :descricao_curta,
                    descricao_longa = :descricao_longa,
                    id_categoria = :id_categoria,
                    preco = :preco,
                    preco_promocional = :preco_promocional,
                    quantidade = :quantidade,
                    quantidade_minima = :quantidade_minima,
                    peso = :peso,
                    unidade_medida = :unidade_medida,
                    disponivel = :disponivel,
                    destaque = :destaque,
                    mais_vendido = :mais_vendido
                  WHERE id = :id";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':descricao_curta', $descricao_curta);
        $stmt->bindValue(':descricao_longa', $descricao_longa);
        $stmt->bindValue(':id_categoria', $id_categoria, PDO::PARAM_INT);
        $stmt->bindValue(':preco', $preco);
        $stmt->bindValue(':preco_promocional', $preco_promocional);
        $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue(':quantidade_minima', $quantidade_minima, PDO::PARAM_INT);
        $stmt->bindValue(':peso', $peso);
        $stmt->bindValue(':unidade_medida', $unidade_medida);
        $stmt->bindValue(':disponivel', $disponivel, PDO::PARAM_INT);
        $stmt->bindValue(':destaque', $destaque, PDO::PARAM_INT);
        $stmt->bindValue(':mais_vendido', $mais_vendido, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Produto atualizado com sucesso']);
        } else {
            throw new Exception('Erro ao atualizar produto');
        }
    } else {
        $query = "INSERT INTO produtos 
                    (nome, descricao_curta, descricao_longa, id_categoria, preco, preco_promocional, 
                     quantidade, quantidade_minima, peso, unidade_medida, disponivel, destaque, mais_vendido) 
                  VALUES 
                    (:nome, :descricao_curta, :descricao_longa, :id_categoria, :preco, :preco_promocional,
                     :quantidade, :quantidade_minima, :peso, :unidade_medida, :disponivel, :destaque, :mais_vendido)";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':descricao_curta', $descricao_curta);
        $stmt->bindValue(':descricao_longa', $descricao_longa);
        $stmt->bindValue(':id_categoria', $id_categoria, PDO::PARAM_INT);
        $stmt->bindValue(':preco', $preco);
        $stmt->bindValue(':preco_promocional', $preco_promocional);
        $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue(':quantidade_minima', $quantidade_minima, PDO::PARAM_INT);
        $stmt->bindValue(':peso', $peso);
        $stmt->bindValue(':unidade_medida', $unidade_medida);
        $stmt->bindValue(':disponivel', $disponivel, PDO::PARAM_INT);
        $stmt->bindValue(':destaque', $destaque, PDO::PARAM_INT);
        $stmt->bindValue(':mais_vendido', $mais_vendido, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Produto criado com sucesso']);
        } else {
            throw new Exception('Erro ao criar produto');
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

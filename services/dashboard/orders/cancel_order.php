<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Utilizador não autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id = $_POST['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'] ?? '';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID da encomenda não fornecido']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT id, estado, numero_encomenda, pagamento_confirmado FROM encomendas
              WHERE id = :id AND (id_utilizador = :user_id OR (id_utilizador IS NULL AND email = :email))";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':email', $user_email);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'Encomenda não encontrada']);
        exit;
    }

    $encomenda = $stmt->fetch(PDO::FETCH_ASSOC);

    $estados_cancelaveis = ['pendente'];
    $pagamentoConfirmado = isset($encomenda['pagamento_confirmado']) ? (int)$encomenda['pagamento_confirmado'] : 0;
    if (!in_array($encomenda['estado'], $estados_cancelaveis) || $pagamentoConfirmado === 1) {
        $motivo = $pagamentoConfirmado === 1 ? 'Pagamento já confirmado' : ('status: ' . ucfirst($encomenda['estado']));
        echo json_encode(['success' => false, 'message' => 'Esta encomenda não pode ser cancelada (' . $motivo . ')']);
        exit;
    }

    $db->beginTransaction();

    try {
        $produtos_query = "SELECT id_produto, quantidade FROM encomenda_produtos WHERE id_encomenda = :id_encomenda";
        $produtos_stmt = $db->prepare($produtos_query);
        $produtos_stmt->bindParam(':id_encomenda', $id);
        $produtos_stmt->execute();
        $produtos = $produtos_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($produtos as $produto) {
            $restore_query = "UPDATE produtos SET quantidade_disponivel = quantidade_disponivel + :quantidade WHERE id = :id_produto";
            $restore_stmt = $db->prepare($restore_query);
            $restore_stmt->bindParam(':quantidade', $produto['quantidade'], PDO::PARAM_INT);
            $restore_stmt->bindParam(':id_produto', $produto['id_produto'], PDO::PARAM_INT);
            $restore_stmt->execute();
        }

        $update_query = "UPDATE encomendas SET estado = 'cancelada', data_cancelamento = NOW() WHERE id = :id";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bindParam(':id', $id);
        $update_stmt->execute();

        $db->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Encomenda cancelada com sucesso e estoque restaurado!',
            'numero_encomenda' => $encomenda['numero_encomenda']
        ]);
    } catch (PDOException $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erro ao cancelar a encomenda: ' . $e->getMessage()]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao cancelar encomenda: ' . $e->getMessage()]);
}

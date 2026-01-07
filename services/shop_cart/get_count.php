<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$count = 0;

if (isset($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $count += (int)($item['quantidade'] ?? 0);
    }
}

echo json_encode(['success' => true, 'count' => $count]);

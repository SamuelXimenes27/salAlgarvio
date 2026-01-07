<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

unset($_SESSION['carrinho']);

echo json_encode([
    'success' => true,
    'message' => 'Carrinho limpo',
    'count' => 0
]);

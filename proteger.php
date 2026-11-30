<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    $requisicaoAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    $aceitaJson = !empty($_SERVER['HTTP_ACCEPT'])
        && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
    $enviaJson = !empty($_SERVER['CONTENT_TYPE'])
        && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false;
    $modoApi = !empty($protegerModoApi) || $requisicaoAjax || $aceitaJson || $enviaJson;

    if ($modoApi) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Usuário não autenticado.'
        ]);
        exit;
    }

    header('Location: index.php');
    exit;
}
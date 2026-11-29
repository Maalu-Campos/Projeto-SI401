<?php

declare(strict_types=1);

require_once __DIR__ . '/conexao.php';

function responderPartida(int $status, bool $sucesso, string $mensagem): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['sucesso' => $sucesso, 'mensagem' => $mensagem], JSON_UNESCAPED_UNICODE);
    exit;
}

function lerInteiroPartida(stdClass $dados, string $campo, int $minimo, int $maximo): int
{
    $valor = $dados->$campo ?? null;
    if (!is_int($valor) || $valor < $minimo || $valor > $maximo) {
        responderPartida(422, false, "Valor inválido para $campo.");
    }
    return $valor;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responderPartida(405, false, 'Use o método POST.');
}

if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    responderPartida(500, false, 'Não foi possível abrir a sessão.');
}

$usuarioId = filter_var($_SESSION['usuario_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
session_write_close();
if ($usuarioId === false) {
    responderPartida(401, false, 'Entre na sua conta para salvar a partida.');
}

$tipo = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
if ($tipo !== 'application/json') {
    responderPartida(415, false, 'Envie os dados em JSON.');
}

try {
    $dados = json_decode(file_get_contents('php://input'), false, 32, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    responderPartida(400, false, 'O JSON da partida é inválido.');
}
if (!$dados instanceof stdClass) {
    responderPartida(400, false, 'Envie um objeto JSON com os dados da partida.');
}

$linhas = lerInteiroPartida($dados, 'linhas', 1, 64);
$colunas = lerInteiroPartida($dados, 'colunas', 1, 64);
$totalBuracos = $linhas * $colunas;
if ($totalBuracos < 4 || $totalBuracos > 64) {
    responderPartida(422, false, 'O tabuleiro precisa ter entre 4 e 64 buracos.');
}

$modalidade = $dados->modalidade ?? null;
if (!in_array($modalidade, ['classica', 'explosiva'], true)) {
    responderPartida(422, false, 'Escolha a modalidade Clássica ou Explosiva.');
}

$acertosTotais = lerInteiroPartida($dados, 'acertosTotais', 0, 2147483647);
$pontuacaoMinima = $modalidade === 'classica' ? 0 : -2147483648;
$pontuacao = lerInteiroPartida($dados, 'pontuacao', $pontuacaoMinima, 2147483647);
$nivel = lerInteiroPartida($dados, 'nivel', 1, 2147483647);

try {
    $consulta = obterConexao()->prepare(
        'INSERT INTO partidas (usuario_id, linhas, colunas, modalidade, acertos_totais, pontuacao, nivel)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $consulta->execute([$usuarioId, $linhas, $colunas, $modalidade, $acertosTotais, $pontuacao, $nivel]);
} catch (PDOException $erro) {
    if (($erro->errorInfo[1] ?? null) === 1452) {
        responderPartida(401, false, 'Entre novamente na sua conta para salvar a partida.');
    }
    error_log('Falha ao gravar partida. Código PDO: ' . $erro->getCode());
    responderPartida(500, false, 'Não foi possível gravar a partida.');
}

responderPartida(201, true, 'Partida salva.');

<?php
session_start();

require_once __DIR__ . '/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.html');
    exit;
}

$pdo = obterConexao();

$consulta = $pdo->query(
    'SELECT u.username, p.usuario_id, p.linhas, p.colunas,
            p.modalidade, p.pontuacao, p.nivel, p.data_hora
     FROM partidas p
     INNER JOIN usuarios u ON p.usuario_id = u.id
     ORDER BY p.pontuacao DESC, p.nivel DESC,
              p.data_hora ASC, p.id ASC'
);

$ranking = [];
$jogadores = [];

foreach ($consulta->fetchAll() as $partida) {
    $id = $partida['usuario_id'];

    if (!isset($jogadores[$id])) {
        $ranking[] = $partida;
        $jogadores[$id] = true;
    }
}
?>

<!DOCTYPE html> 
<html lang="pt-br">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta charset="UTF-8">
        <title>Whack-a-Mole</title>
        <link rel="stylesheet" href="style.css">
        <link rel="icon" href="imagens/icon.png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jersey+10&display=swap" rel="stylesheet">
    </head>

    <body>
        <header class="cabecalho">
            <img class="logo" src="imagens/logo.png" alt="Whack-a-Mole">

            <nav class="menu">
                <a href="novo-jogo.html">Jogo</a>
                <a href="ranking.php" class="ativo">Ranking</a>
                <a href="perfil.html">Meu perfil</a>
                <a href="index.html">Sair</a>
            </nav>
        </header>
        
        <main class="ranking">
                <div class="podio-container">
                <img class="podio" src="imagens/podium.gif" alt="Pódio dos três melhores jogadores">
                <div class="nomes-podio">
                <div class="nome-j2">
                        <?= htmlspecialchars($ranking[1]['username'] ?? '-') ?>
                </div>
                <div class="nome-j1">
                        <?= htmlspecialchars($ranking[0]['username'] ?? '-') ?>
                </div>
                <div class="nome-j3">
                        <?= htmlspecialchars($ranking[2]['username'] ?? '-') ?>
                </div>
                </div>

                </div>

                <section class="ranking-global">
                        <h1>Ranking Global</h1>
                        <table>
                                <tr>
                                        <td class="titulo-tabela">Jogador</td>
                                        <td class="titulo-tabela">Tabuleiro</td>
                                        <td class="titulo-tabela">Modalidade</td>
                                        <td class="titulo-tabela">Pontuação</td>
                                        <td class="titulo-tabela">Nível</td>
                                </tr>

                               
                                <?php if (empty($ranking)): ?>
                                <tr>
                                        <td colspan="5">Nenhuma partida registrada.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($ranking as $partida): ?>
                                        <tr>
                                        <td><?= htmlspecialchars($partida['username']) ?></td>
                                        <td><?= $partida['linhas'] ?>x<?= $partida['colunas'] ?></td>
                                        <td><?= $partida['modalidade'] === 'classica' ? 'Clássica' : 'Explosiva' ?></td>
                                        <td><?= $partida['pontuacao'] ?></td>
                                        <td><?= $partida['nivel'] ?></td>
                                        </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>                               
                        </table>
                </section>

        </main>
    </body>
</html>

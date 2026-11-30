<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

header('Cache-Control: no-store');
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
        <script src="fluxo-jogo.js" defer></script>
    </head>
    <body>
        <header class="cabecalho">
            <img class="logo" src="imagens/logo.png" alt="Whack-a-Mole">

            <nav class="menu">
                <a href="novo-jogo.php" class="ativo">Jogo</a>
                <a href="ranking.php">Ranking</a>
                <a href="perfil.php" >Meu perfil</a>
                <a href="sair.php">Sair</a>
            </nav>
        </header>
        <main class="caixa fim-jogo">
            <h1>Partida Encerrada</h1>
            <div class="resultado">
                <h2>Pontuação</h2>
                <p id="resultado-pontuacao">0</p>

                <h2>Nível</h2>
                <p id="resultado-nivel">1</p>
            </div>
            <div class="botoes-fim">
                <a href="novo-jogo.php"
                    id="jogar-novamente"
                    class="botao-fim">
                    Jogar novamente
                </a>
                <a href="novo-jogo.php" class="botao-fim">
                    Voltar
                </a>
            </div>
        </main>
    </body>
</html>

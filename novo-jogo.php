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
        <script src="script.js" defer></script>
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
        <main>
             <section class="caixa novo-jogo">
                <h1>Nova Partida</h1>
                    <form class="form-novo-jogo" id="form-configuracao" novalidate>
                        <h2>Tamanho do tabuleiro</h2>

                        <div class="dimensoes-tabuleiro">
                            <div class="dimensao">
                                <label for="linhas">Linhas</label>

                                <input
                                    type="number"
                                    id="linhas"
                                    name="linhas"
                                    min="1"
                                    max="64"
                                    step="1"
                                    required>
                            </div>

                            <div class="dimensao">
                                <label for="colunas">Colunas</label>

                                <input
                                    type="number"
                                    id="colunas"
                                    name="colunas"
                                    min="1"
                                    max="64"
                                    step="1"
                                    required>
                            </div>
                        </div>

                        <h2>Modalidade</h2>

                        <div class="modalidades">
                            <div class="modalidade">
                                <input
                                    type="radio"
                                    id="classica"
                                    name="modalidade"
                                    value="classica">

                                <label for="classica">Clássica</label>
                            </div>

                            <div class="modalidade">
                                <input
                                    type="radio"
                                    id="explosiva"
                                    name="modalidade"
                                    value="explosiva">

                                <label for="explosiva">Explosiva</label>
                            </div>
                        </div>

                        <p
                            id="mensagem-erro"
                            class="mensagem-erro"
                            role="alert">
                        </p>

                        <button type="submit" class="botao-iniciar">
                            Iniciar partida
                        </button>
                    </form>
            </section>
        </main>
    </body>
</html>

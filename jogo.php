<?php
require __DIR__ . '/proteger.php';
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
        <script src="pontuacao.js" defer></script>
        <script src="personagens.js" defer></script>
        <script src="niveis.js" defer></script>
        <script src="fluxo-jogo.js" defer></script>
        
    </head>
    <body>
        <header class="cabecalho">
            <img class="logo" src="imagens/logo.png" alt="Whack-a-Mole">

            <nav class="menu">
                <a href="novo-jogo.php" class="ativo">Jogo</a>
                <a href="ranking.php">Ranking</a>
                <a href="perfil.php">Meu perfil</a>
                <a href="sair.php">Sair</a>
            </nav>
        </header>
        <main>
             <section class="jogo">
            <section class="painel-jogo">
                <h1 id="nivel-jogo">Nível 1</h1>
                <div class="informacoes-jogo">
             <div>
       <p>Tempo restante</p>
       <p id="tempo-restante">00:00</p>
                </div>
                <div>
                    <p>Modalidade</p>
                    <p id="modalidade-jogo">—</p>
                </div>
                <div>
                    <p>Acertos</p>
                    <p id="acertos-jogo">0</p>
                </div>
                <div>
                    <p>Precisão</p>
                    <p id="precisao-jogo">0%</p>
                </div>
                <div>
                    <p>Necessário</p>
                    <p id="necessario-jogo">—</p>
                </div>
                </div>
                </section>

            <p
                id="mensagem-erro"
                class="mensagem-erro"
                role="alert">
            </p>

            <p id="voltar-configuracao" hidden>
                <a href="novo-jogo.php">
                    Voltar e escolher as configurações
                </a>
            </p>

            <div id="mensagem-transicao" class="mensagem-transicao" hidden>
                <p id="texto-transicao" role="status"></p>
                <button id="botao-proximo-nivel" type="button">
                    Começar próximo nível
                </button>
            </div>

            <div class="area-tabuleiro">
                <div
                    id="tabuleiro"
                    class="tabuleiro"
                    data-demo-autostart="false"
                    role="group"
                    aria-label="Tabuleiro do jogo">
                </div>
            </div>

            <a href="novo-jogo.php" class="botao-desistir">
                Desistir da partida
            </a>
            <section class="historico">
                <h2>Histórico de partidas</h2>
                <table>
                    <tr class="titulo-historico">
                        <td>Jogador</td>
                        <td>Tabuleiro</td>
                        <td>Modalidade</td>
                        <td>Pontuação</td>
                        <td>Nível</td>
                        <td>Data/hora</td>
                    </tr>
                    <tr>
                        <td>Malu</td>
                        <td>4x4</td>
                        <td>clássico</td>
                        <td>42</td>
                        <td>5</td>
                        <td>29/09 15:54</td>
                    </tr>
                    <tr>
                        <td>Malu</td>
                        <td>5x7</td>
                        <td>explosivo</td>
                        <td>23</td>
                        <td>7</td>
                        <td>29/09 23:24</td>
                    </tr>
                </table>
            </section>

        </section>
        </main>
    </body>
</html>

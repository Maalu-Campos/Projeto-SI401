// PARTE MARIA: controle de fluxo do jogo e integração com o back-end.

// Trava para evitar dois envios da mesma partida na página atual.
let finalizandoPartida = false;
let botaoDesistir = document.querySelector(".botao-desistir");

async function finalizarPartida(resumo, desistiu) {
    if (finalizandoPartida) {
        return;
    }

    finalizandoPartida = true;

    let parametros = new URLSearchParams(window.location.search);

    let dados = {
        linhas: Number(parametros.get("linhas")),
        colunas: Number(parametros.get("colunas")),
        modalidade: parametros.get("modalidade"),
        acertosTotais: resumo.acertosTotais,
        pontuacao: resumo.pontuacao,
        nivel: resumo.nivel
    };

    try {
        // Interrompe o cronômetro, as transições e os personagens.
        window.Niveis.parar();

        if (botaoDesistir !== null) {
            botaoDesistir.textContent = "Salvando partida...";
        }

        // Envia o resumo ao PHP como JSON pelo método POST.
        let resposta = await fetch("salvar_partida.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(dados)
        });

        let resultado = await resposta.json();

        if (!resposta.ok || resultado.sucesso !== true) {
            throw new Error(resultado.mensagem || "Erro ao salvar a partida.");
        }

        // Só navega depois da confirmação do servidor.
        if (desistiu) {
            window.location.href = "novo-jogo.php";
        } else {
            let resultadoURL = new URLSearchParams(dados);
            window.location.href = "fim-jogo.php?" + resultadoURL.toString();
        }

    } catch (erro) {
        console.error(erro);

        // Não repetir automaticamente: o servidor pode ter gravado os dados.
        if (botaoDesistir !== null) {
            botaoDesistir.textContent = "Falha na confirmação";
        }

        let mensagem = document.getElementById("mensagem-erro");
        if (mensagem !== null) {
            mensagem.textContent = "Não foi possível confirmar o salvamento. "
                + erro.message + " Confira o histórico antes de iniciar outra partida.";
        }
    }
}

// Derrota: utiliza o resumo enviado pelo controle de níveis.
document.addEventListener("jogo:partida-perdida", function(evento) {
    finalizarPartida(evento.detail, false);
});

// Desistência: recupera o resumo atual antes de parar a partida.
if (botaoDesistir !== null) {
    botaoDesistir.addEventListener("click", function(evento) {
        evento.preventDefault();

        if (finalizandoPartida) {
            return;
        }

        let parametros = new URLSearchParams(window.location.search);
        let erro = validarConfiguracoes(
            Number(parametros.get("linhas")),
            Number(parametros.get("colunas")),
            parametros.get("modalidade")
        );

        // Uma configuração inválida não representa uma partida iniciada.
        if (erro !== "") {
            window.location.href = "novo-jogo.php";
            return;
        }

        let resumo = window.Pontuacao.obterResumo();
        finalizarPartida(resumo, true);
    });
}


let campoPontuacao = document.getElementById("resultado-pontuacao");
let campoNivel = document.getElementById("resultado-nivel");
let botaoJogarNovamente = document.getElementById("jogar-novamente");

if (
    campoPontuacao !== null &&
    campoNivel !== null &&
    botaoJogarNovamente !== null
) {

    let parametros = new URLSearchParams(window.location.search);

    let pontuacao = parametros.get("pontuacao");
    let nivel = parametros.get("nivel");
    let linhas = parametros.get("linhas");
    let colunas = parametros.get("colunas");
    let modalidade = parametros.get("modalidade");

    campoPontuacao.textContent = pontuacao;
    campoNivel.textContent = nivel;

    botaoJogarNovamente.href =
        "jogo.php"
        + "?linhas=" + linhas
        + "&colunas=" + colunas
        + "&modalidade=" + modalidade;
}

let tabuleiro = document.getElementById("tabuleiro");

if (tabuleiro !== null) {

    let martelo = document.createElement("img");

    martelo.src = "imagens/martelo_normal.png";
    martelo.className = "cursor-martelo";

    document.body.appendChild(martelo);


    tabuleiro.addEventListener("mousemove", function(evento) {

        martelo.style.display = "block";

        martelo.style.left = (evento.clientX - 20) + "px";
        martelo.style.top = (evento.clientY - 20) + "px";
    });


    tabuleiro.addEventListener("mousedown", function() {

        martelo.src = "imagens/martelo_batendo.png";
    });


    tabuleiro.addEventListener("mouseup", function() {

        martelo.src = "imagens/martelo_normal.png";
    });


    tabuleiro.addEventListener("mouseleave", function() {

        martelo.style.display = "none";
        martelo.src = "imagens/martelo_normal.png";
    });

}
<?php
require __DIR__ . '/proteger.php';
require_once __DIR__ . '/conexao.php';
$pdo = obterConexao();

$idUsuario = $_SESSION['usuario_id'];

$consulta = $pdo->prepare(
    'SELECT nome, email, telefone, data_nascimento, cpf, username
     FROM usuarios WHERE id = ?'
);
$consulta->execute([$idUsuario]);
$usuario = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header('Location: sair.php');
    exit;
}

if (empty($_SESSION['token_perfil'])) {
    $_SESSION['token_perfil'] = bin2hex(random_bytes(32));
}

$erro = '';
$salvo = !empty($_SESSION['perfil_salvo']);
unset($_SESSION['perfil_salvo']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_perfil'] ?? '';
    $novaSenha = $_POST['nova_senha'] ?? '';

    foreach (['nome', 'email', 'telefone'] as $campo) {
        $valor = $_POST[$campo] ?? '';
        $usuario[$campo] = is_string($valor) ? trim($valor) : '';
    }

    if (!is_string($token) || !hash_equals($_SESSION['token_perfil'], $token)) {
        $erro = 'Recarregue a página e tente novamente.';
    } elseif ($usuario['nome'] === '' || $usuario['telefone'] === '') {
        $erro = 'Preencha o nome e o telefone.';
    } elseif (!filter_var($usuario['email'], FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (!is_string($novaSenha) || strlen($novaSenha) > 72 || strpos($novaSenha, "\0") !== false) {
        $erro = 'Informe uma senha válida de até 72 bytes.';
    } else {
        $sql = 'UPDATE usuarios SET nome = ?, email = ?, telefone = ?';
        $valores = [$usuario['nome'], $usuario['email'], $usuario['telefone']];

        if ($novaSenha !== '') {
            $sql .= ', senha_hash = ?';
            $valores[] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id = ?';
        $valores[] = $idUsuario;

        try {
            $consulta = $pdo->prepare($sql);
            $consulta->execute($valores);

            $_SESSION['perfil_salvo'] = true;
            header('Location: perfil.php');
            exit;
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $erro = 'Já existe uma conta com os dados informados.';
        }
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
                <a href="novo-jogo.php">Jogo</a>
                <a href="ranking.php">Ranking</a>
                <a href="perfil.php" class="ativo">Meu perfil</a>
                <a href="sair.php">Sair</a>
            </nav>
        </header>
        <main class="caixa perfil">
            <h1>Perfil</h1>

            <?php if ($erro !== ''): ?>
                    <p class="mensagem-erro" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <?php endif; ?>
            <?php if ($salvo): ?>
                <p role="status">Alterações salvas.</p>
            <?php endif; ?>
            <form class="form perfil-form" method="post" action="perfil.php">
                <input type="hidden" name="token_perfil" value="<?= htmlspecialchars($_SESSION['token_perfil'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                <div class="campo">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                </div>

                <div class="campo">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                </div>

                <div class="campo">
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($usuario['telefone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                </div>

                <div class="campo">
                    <label for="data">Data de Nascimento:</label>
                    <input class="nao-editavel"
                        type="text"
                        id="data"
                        value="<?= htmlspecialchars($usuario['data_nascimento'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        readonly>
                </div>

                <div class="campo">
                    <label for="cpf">CPF:</label>
                    <input class="nao-editavel"
                        type="text"
                        id="cpf"
                        value="<?= htmlspecialchars($usuario['cpf'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        readonly>
                </div>

                <div class="campo">
                    <label for="usuario">Usuário:</label>
                    <input class="nao-editavel"
                        type="text"
                        id="usuario"
                        value="<?= htmlspecialchars($usuario['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                        readonly>
                </div>
                <div class="campo">
                    <label for="nova-senha">Nova senha (opcional):</label>
                    <input type="password" id="nova-senha" name="nova_senha" autocomplete="new-password">
                </div>
                <button type="submit" class="botao-salvar">Salvar alterações</button>
            </form>
        </main>
    </body>
</html>

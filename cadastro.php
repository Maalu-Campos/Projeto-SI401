<?php
$erro = '';
$dados = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nome', 'data', 'cpf', 'telefone', 'email', 'usuario'] as $campo) {
        $valor = $_POST[$campo] ?? '';
        $dados[$campo] = is_string($valor) ? trim($valor, " \t\n\r") : '';
    }

    $senha = $_POST['senha'] ?? '';
    $data = false;
    if (preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $dados['data'])) {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dados['data']);
    }

    if (in_array('', $dados, true) || !is_string($senha) || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!$data || $data->format('Y-m-d') !== $dados['data'] || $data > new DateTimeImmutable('today')) {
        $erro = 'Informe uma data de nascimento válida.';
    } elseif (!preg_match('/^(?:[0-9]{11}|[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2})$/D', $dados['cpf'])) {
        $erro = 'Informe o CPF com 11 dígitos.';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (strlen($senha) > 72 || strpos($senha, "\0") !== false) {
        $erro = 'Informe uma senha válida de até 72 bytes.';
    } else {
        require_once __DIR__ . '/conexao.php';
        $pdo = obterConexao();

        $cpf = preg_replace('/\D/', '', $dados['cpf']);

        try {
            $usuarioExistente = $pdo->prepare('SELECT id FROM usuarios WHERE username = ?');
            $usuarioExistente->execute([$dados['usuario']]);

            $cpfExistente = $pdo->prepare('SELECT id FROM usuarios WHERE cpf = ?');
            $cpfExistente->execute([$cpf]);

            if ($usuarioExistente->fetchColumn()) {
                $erro = 'Esse nome de usuário já está em uso.';
            } elseif ($cpfExistente->fetchColumn()) {
                $erro = 'Esse CPF já está cadastrado.';
            } else {
                $consulta = $pdo->prepare(
                    'INSERT INTO usuarios
                        (nome, data_nascimento, cpf, telefone, email, username, senha_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $consulta->execute([
                    $dados['nome'],
                    $dados['data'],
                    $cpf,
                    $dados['telefone'],
                    $dados['email'],
                    $dados['usuario'],
                    password_hash($senha, PASSWORD_DEFAULT),
                ]);

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $usuarioExistente = $pdo->prepare('SELECT id FROM usuarios WHERE username = ?');
            $usuarioExistente->execute([$dados['usuario']]);
            $erro = $usuarioExistente->fetchColumn()
                ? 'Esse nome de usuário já está em uso.'
                : 'Esse CPF já está cadastrado.';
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
        </header>
        <main class="caixa">
                <h1>Criar Conta</h1>
                <?php if ($erro !== ''): ?>
                    <p class="mensagem-erro" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <?php endif; ?>
                <form class="form" method="post" action="cadastro.php">
                    <div class="campo">
                        <label for="nome">Nome Completo:</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($dados['nome'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="data">Data de Nascimento:</label>
                        <input type="date" id="data" name="data" value="<?= htmlspecialchars($dados['data'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="cpf">CPF:</label>
                        <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($dados['cpf'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="telefone">Telefone:</label>
                        <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($dados['telefone'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($dados['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="usuario">Usuário:</label>
                        <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($dados['usuario'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="senha">Senha:</label>
                        <input type="password" id="senha" name="senha" required>
                    </div>
                    <button type="submit">Criar Conta</button>
                </form>
                <div class="possui-conta">
                    <p>Já possui uma conta?</p> 
                    <a href="index.php">Entrar</a>
                </div>
        </main>
    </body>
</html>

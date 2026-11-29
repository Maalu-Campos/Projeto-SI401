<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario_id'])) {
    header('Location: novo-jogo.php');
    exit;
}

$erro = '';
$usuarioDigitado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioDigitado = trim($_POST['usuario'] ?? '');
    $senhaDigitada = $_POST['senha'] ?? '';

    if ($usuarioDigitado === '' || $senhaDigitada === '') {
        $erro = 'Informe seu usuário e sua senha.';
    } else {
        try {
            require_once __DIR__ . '/conexao.php';
            $pdo = obterConexao();

            $sql = 'SELECT id, username, senha_hash FROM usuarios WHERE username = :username LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':username' => $usuarioDigitado]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senhaDigitada, $usuario['senha_hash'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $usuario['id'];
                $_SESSION['usuario_username'] = $usuario['username'];

                header('Location: novo-jogo.php');
                exit;
            } else {
                $erro = 'Usuário ou senha incorretos.';
            }
        } catch (PDOException $e) {
            $erro = 'Não foi possível validar o login no momento. Tente novamente.';
        }
    }
}
?>

<!-- Planejamento dessa pagina:
 LOGO / NOME DO JOGO

Entrar

Usuário
[________________]

Senha
[________________]

[ Entrar ]

Ainda não possui uma conta?
Cadastre-se
-->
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
                <h1>Entrar</h1>
                <form class="form" method="post" action="index.php">
                    <div class="campo">
                        <label for="usuario">Usuário:</label>
                        <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuarioDigitado, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="campo">
                        <label for="senha">Senha:</label>
                        <input type="password" id="senha" name="senha" required>
                    </div>
                    <?php if ($erro !== ''): ?>
                        <p class="mensagem-erro" role="alert"><?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <button type="submit">Entrar</button>
                </form>
                <section class="novo-cadastro">
                    <p>Não possui uma conta?</p> 
                    <a href="cadastro.php">Cadastre-se</a>
                </section>
        </main>
    </body>
</html>

<?php
session_start();
include 'conexao.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    try {
        $stmt = $pdo->prepare("SELECT id_usuario, nome_usuario, senha_usuario, tipo_usuario FROM usuarios WHERE email_usuario = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha_usuario'])) {
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nome'] = $usuario['nome_usuario'];
            $_SESSION['usuario_tipo'] = $usuario['tipo_usuario'];

            header($usuario['tipo_usuario'] == 'admin' ? "Location: produtos.php" : "Location: inicio.php");
            exit;
        } else {
            $erro = "Email ou senha incorretos!";
        }
    } catch (PDOException $e) {
        $erro = "Erro ao processar o login. Tente novamente mais tarde.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Lookware</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary-bg-color: #FBEAC3;
    --text-color: #333;
    --link-color: #555;
    --container-bg: rgba(255, 255, 255, 0.95);
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    --border-radius: 8px;
}

* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url('uploads/background.jpg') no-repeat center center/cover;
    position: relative;
}

body::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.25);
    z-index: 0;
}

.login-container {
    width: 90%;
    max-width: 400px;
    background-color: var(--container-bg);
    padding: 30px 25px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    text-align: center;
    z-index: 1;
}

.logo {
    max-width: 150px;
    margin-bottom: 20px;
}

h2 {
    font-size: 28px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 25px;
}

.form-group {
    text-align: left;
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 400;
    color: var(--text-color);
    font-size: 15px;
}

input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ccc;
    border-radius: var(--border-radius);
    font-size: 16px;
    background-color: #fff;
    transition: border-color 0.3s;
}

input::placeholder {
    color: #aaa;
    font-size: 14px;
}

input:focus {
    border-color: var(--primary-bg-color);
    outline: none;
}

button[type="submit"] {
    width: 100%;
    padding: 15px;
    background-color: var(--primary-bg-color);
    color: var(--text-color);
    border: none;
    border-radius: var(--border-radius);
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    letter-spacing: 1px;
    margin-top: 10px;
    transition: background-color 0.3s;
}

button[type="submit"]:hover {
    background-color: #ffd87d;
}

.signup-link {
    margin-top: 20px;
    font-size: 14px;
    color: var(--text-color);
}

.signup-link a {
    color: var(--link-color);
    text-decoration: none;
    font-weight: 600;
}

.signup-link a:hover {
    color: var(--text-color);
    text-decoration: underline;
}

.error-message {
    color: #d9534f;
    margin-bottom: 15px;
    font-weight: 500;
    font-size: 14px;
    text-align: center;
}

/* Responsividade */
@media (max-width: 600px) {
    .login-container {
        padding: 25px 15px;
    }
    h2 {
        font-size: 24px;
    }
}
@media (max-height: 500px) {
    body {
        align-items: flex-start;
        padding-top: 30px;
    }
}
</style>
</head>
<body>
<div class="login-container">
    <img src="uploads/logo_iw.png" alt="Lookware Logo" class="logo">
    <h2>LOGIN</h2>

    <?php if (!empty($erro)): ?>
        <p class="error-message"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Insira seu e-mail" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Insira sua senha" required>
        </div>
        <button type="submit">Entrar</button>
    </form>

    <p class="signup-link">
        Não tem uma conta? <a href="cadastro.php">Cadastre-se</a>
    </p>
</div>
</body>
</html>

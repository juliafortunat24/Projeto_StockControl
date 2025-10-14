<?php
include 'conexao.php';

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $tipo = 'cliente';

    $senha_hashed = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $stmt_check = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email_usuario = ?");
        $stmt_check->execute([$email]);

        if ($stmt_check->rowCount() > 0) {
            $erro = "Este e-mail já está cadastrado!";
        } else {
            $stmt_insert = $pdo->prepare("INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario) VALUES (?, ?, ?, ?)");
            if ($stmt_insert->execute([$nome, $email, $senha_hashed, $tipo])) {
                $sucesso = "Cadastro realizado com sucesso! Você será redirecionado em 3 segundos...";
                header("Refresh: 3; URL=index.php");
            } else {
                $erro = "Erro ao cadastrar! Tente novamente.";
            }
        }
    } catch (PDOException $e) {
        $erro = "Erro de conexão com o banco de dados. Tente novamente mais tarde.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro - Lookware</title>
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

input[type="text"],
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

.message-box {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 4px;
    font-weight: 500;
    font-size: 14px;
    text-align: center;
}

.error-message {
    color: #a94442;
    background-color: #f2dede;
    border: 1px solid #ebccd1;
}

.success-message {
    color: #3c763d;
    background-color: #dff0d8;
    border: 1px solid #d6e9c6;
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

    <h2>CADASTRO</h2>

    <?php if (!empty($erro)): ?>
        <p class="message-box error-message"><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>
    
    <?php if (!empty($sucesso)): ?>
        <p class="message-box success-message"><?php echo htmlspecialchars($sucesso); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" placeholder="Insira seu nome completo" required>
        </div>
        
        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Insira seu e-mail" required>
        </div>

        <div class="form-group">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>
        </div>
        
        <input type="hidden" name="tipo" value="cliente">

        <button type="submit">Cadastrar</button>
    </form>

    <p class="signup-link">
        Já tem conta? <a href="index.php">Login</a>
    </p>
</div>
</body>
</html>

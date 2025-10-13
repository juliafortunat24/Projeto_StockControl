<?php
// =================================================================
// CÓDIGO PHP DE BACKEND (AUTENTICAÇÃO)
// =================================================================
session_start();
include 'conexao.php'; // Certifique-se que este arquivo existe e está configurado

$erro = ""; // Inicializa a variável de erro

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Coleta e sanitização básica dos dados
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // 2. Busca usuário pelo email usando Prepared Statement (Segurança contra SQL Injection)
    try {
        $stmt = $pdo->prepare("SELECT id_usuario, nome_usuario, senha_usuario, tipo_usuario FROM usuarios WHERE email_usuario = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Verifica se o usuário existe e se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha_usuario'])) {
            // LOGIN BEM-SUCEDIDO: Armazena informações na sessão
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nome'] = $usuario['nome_usuario'];
            $_SESSION['usuario_tipo'] = $usuario['tipo_usuario'];

            // 4. Redireciona conforme tipo de usuário
            if ($usuario['tipo_usuario'] == 'admin') {
                header("Location: produtos.php"); // Página exclusiva do admin
            } else {
                header("Location: inicio.php"); // Página do cliente normal
            }
            exit;
        } else {
            // Email ou senha incorretos
            $erro = "Email ou senha incorretos!";
        }
    } catch (PDOException $e) {
        // Trata erro de banco de dados, se necessário
        $erro = "Erro ao processar o login. Tente novamente mais tarde.";
        // Logar o erro real: error_log("Erro de PDO: " . $e->getMessage());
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
            --primary-bg-color: #FBEAC3; /* Cor bege do botão */
            --text-color: #333;
            --link-color: #555;
            --container-bg: rgba(255, 255, 255, 0.9);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            --border-radius: 8px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('uploads/background.jpg'); /* Caminho da imagem de fundo */
            background-size: cover;
            background-position: center;
            position: relative;
            z-index: 1; 
        }

        /* Sobreposição/Overlay para Desfoque e Sombra Suave */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.2); /* Sobreposição translúcida */
            
        }

        .login-container {
            width: 90%;
            max-width: 400px;
            background-color: var(--container-bg);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            z-index: 10;
        }

        .logo {
            max-width: 150px;
        }

        h2 {
            font-size: 28px;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 400;
            color: var(--text-color);
            font-size: 16px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: var(--border-radius);
            box-sizing: border-box;
            font-size: 16px;
            background-color: #fff;
            transition: border-color 0.3s;
        }
        
        /* Estilo para o Placeholder */
        input::placeholder {
            color: #aaa;
            font-size: 14px;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--primary-bg-color);
            outline: none;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 30px;
        }

        .forgot-password a {
            font-size: 14px;
            color: var(--link-color);
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: var(--text-color);
            text-decoration: underline;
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
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #ffd87d;
        }

        .signup-link {
            margin-top: 25px;
            font-size: 14px;
            color: var(--text-color);
        }

        .signup-link a {
            color: var(--link-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .signup-link a:hover {
            color: var(--text-color);
            text-decoration: underline;
        }

        .error-message {
            color: #d9534f; /* Vermelho para erro */
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 14px;
            text-align: center;
        }

        /* Responsividade para telas menores */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            h2 {
                font-size: 24px;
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

            <div class="forgot-password">
                <a href="recuperar_senha.php">Esqueceu a senha? Clique aqui</a>
            </div>

            <button type="submit">Entrar</button>
        </form>

        <p class="signup-link">
            Não tem uma conta? <a href="cadastro.php">Cadastre-se</a>
        </p>
    </div>
</body>
</html>
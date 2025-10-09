<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $tipo = $_POST['tipo'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // criptografando a senha

    // Verifica se email já existe
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email_usuario = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $erro = "Email já cadastrado!";
    } else {
        // Insere usuário no banco
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, tipo_usuario) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$nome, $email, $senha, $tipo])) {
            header("Location: login.php"); // redireciona para login
            exit;
        } else {
            $erro = "Erro ao cadastrar!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>

<body>
    <h2>Cadastro</h2>
    <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="senha" placeholder="Senha" required><br><br>
        <select name="tipo" required>
            <option value="cliente">Cliente</option>
            <option value="admin">Administrador</option>
        </select>

        <button type="submit">Cadastrar</button>
    </form>
    <p>Já tem conta? <a href="login.php">Login</a></p>
</body>

</html>
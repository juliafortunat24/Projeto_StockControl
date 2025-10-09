<?php
session_start();
include 'conexao.php';

// Verifica se é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: inicio.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $quantidade = $_POST['quantidade'];
    $preco = $_POST['preco'];

    // Inicializa nome da imagem como null
    $nome_imagem = null;

    // Upload da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nome_imagem = uniqid() . "." . $extensao;

        // Caminho absoluto da pasta uploads
        $pastaDestino = __DIR__ . "/uploads/";

        // Cria a pasta caso não exista
        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0777, true);
        }

        $caminhoCompleto = $pastaDestino . $nome_imagem;

        if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoCompleto)) {
            $nome_imagem = null;
        }
    }

    // Insere o produto
    $stmt = $pdo->prepare("INSERT INTO produtos (nome_produto, descricao, quantidade, preco, imagem) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$nome, $descricao, $quantidade, $preco, $nome_imagem])) {
        $id_produto_novo = $pdo->lastInsertId();

        $mensagem = "Produto cadastrado com sucesso!";

        // Registrar movimentação
        $stmtLog = $pdo->prepare(
            "INSERT INTO movimentacoes (id_produto, acao, usuario_id, detalhes, data_hora) 
             VALUES (?, 'Criado', ?, ?, NOW())"
        );
        $detalhes = "Novo produto cadastrado: " . $nome;
        $stmtLog->execute([$id_produto_novo, $_SESSION['usuario_id'], $detalhes]);
    } else {
        $mensagem = "Erro ao cadastrar produto!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #333;
            padding: 10px 20px;
            color: white;
        }
        .navbar .logo {
            display: flex;
            align-items: center;
        }
        .navbar .logo img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar .menu a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        .navbar .menu a:hover {
            text-decoration: underline;
        }
        .container {
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">
        <img src="uploads/logo.png" alt="Logo">
        <span>Minha Loja</span>
    </div>
    <div class="menu">
         <a href="produtos.php">Produtos</a>
          <a href="movimentacoes.php">Movimentações</a>
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container">
    <h2>Cadastrar Produto</h2>
    <?php if(isset($mensagem)) echo "<p>$mensagem</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nome" placeholder="Nome do Produto" required><br><br>
        <textarea name="descricao" placeholder="Descrição" required></textarea><br><br>
        <input type="number" name="quantidade" placeholder="Quantidade" required><br><br>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required><br><br>
        <input type="file" name="imagem" accept="image/*"><br><br>
        <button type="submit">Cadastrar Produto</button>
    </form>
    <p><a href="inicio.php">Voltar</a></p>
</div>

</body>
</html>

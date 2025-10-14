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
    $quantidade = $_POST['estoque'];

    $preco_formatado = str_replace(['R$', ' '], '', $_POST['preco']);
    $preco = str_replace(',', '.', $preco_formatado);

    $nome_imagem = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nome_imagem = uniqid() . "." . $extensao;

        $pastaDestino = __DIR__ . "/uploads/";
        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0777, true);
        }

        $caminhoCompleto = $pastaDestino . $nome_imagem;

        if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoCompleto)) {
            $nome_imagem = null;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO produtos (nome_produto, descricao, quantidade, preco, imagem) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$nome, $descricao, $quantidade, $preco, $nome_imagem])) {
        $id_produto_novo = $pdo->lastInsertId();
        $mensagem = "Produto cadastrado com sucesso!";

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
    <title>Novo Produto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --cor-fundo-pagina: #fcfcfc; 
            --cor-card: #fcf7f1;        
            --cor-texto: #333;
            --cor-destaque: #a37c5f;    
            --cor-borda: #eee;
            --cor-borda-input: #ccc;
            --cor-botao: #444;           
            --radius-card: 12px;
            --radius-input: 6px;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--cor-fundo-pagina);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: var(--cor-texto);
        }

        /* --- Navbar --- */
        .navbar {
            width: 100%;
            background-color: #fff;
            border-bottom: 1px solid var(--cor-borda);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000; /* Aumentado z-index */
        }

        .navbar-content {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 35px;
        }

        .menu {
            display: flex;
            gap: 20px;
        }

        .menu a {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: all 0.2s ease;
            padding-bottom: 5px; /* Adicionado para melhor visualização */
        }

        .menu a:hover {
            color: var(--cor-destaque);
        }

        .menu .active {
            font-weight: bold;
            color: var(--cor-texto);
            border-bottom: 2px solid var(--cor-destaque);
        }

        /* --- Botão Hamburguer (REMOVIDO o CSS antigo de span) --- */
        .menu-toggle {
            display: none; /* Esconder por padrão */
            background: none;
            border: none;
            font-size: 24px;
            color: var(--cor-texto);
            cursor: pointer;
            padding: 5px;
        }

        /* --- Menu Responsivo (Ajustado) --- */
        @media (max-width: 768px) {
            .navbar-content {
                padding: 10px 5%; /* Ajuste o padding no mobile */
            }

            .menu-toggle {
                display: block; /* Mostrar o botão Hambúrguer */
            }

            .menu {
                position: absolute;
                top: 55px; /* Altura do topo da navbar */
                right: 0;
                left: 0; /* Ocupa a largura total */
                background: #fff;
                flex-direction: column;
                width: 100%; /* Ocupa 100% da largura */
                text-align: left;
                padding: 10px 0;
                gap: 0;
                box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
                border-top: 1px solid var(--cor-borda);
                display: none; /* Esconde o menu por padrão */
            }

            .menu.show { /* Usando 'show' como no código original */
                display: flex;
            }

            .menu a {
                padding: 10px 5%;
                width: 90%;
                margin: 0 auto;
                border-bottom: none;
            }
        }
        
        /* --- Conteúdo da Página --- */
        .page-content {
            width: 90%;
            max-width: 600px;
            padding-bottom: 50px;
            padding-top: 30px; /* Adicionado um padding superior */
        }
        /* Garantindo responsividade no formulário */
        @media (max-width: 500px) {
            .form-card {
                padding: 20px 15px;
            }
            .header-form h1 {
                font-size: 24px;
            }
            .form-actions button {
                width: 100%;
                padding: 15px 25px; /* Botão maior no mobile */
            }
        }

        .header-form {
            text-align: left;
            margin-bottom: 30px;
        }

        .header-form h1 {
            font-size: 28px;
            color: var(--cor-texto);
        }

        .header-form p {
            font-size: 14px;
            color: #777;
        }

        .form-card {
            background-color: var(--cor-card);
            padding: 30px;
            border-radius: var(--radius-card);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f5eddf;
        }

        .form-card h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: var(--cor-texto);
            border-bottom: 1px solid #e0d9cd;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            color: var(--cor-texto);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input:not([type="file"]),
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--cor-borda-input);
            border-radius: var(--radius-input);
            background-color: white;
            font-size: 16px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--cor-destaque);
            outline: none;
        }

        .inline-group {
            margin-bottom: 20px;
        }

        .half-width {
            max-width: 100%;
        }

        .form-actions {
            text-align: right;
            margin-top: 25px;
        }

        .form-actions button {
            background-color: var(--cor-botao);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: var(--radius-input);
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .form-actions button:hover {
            background-color: var(--cor-destaque);
        }

        .mensagem {
            text-align: center;
            background-color: #e0f7e0;
            border: 1px solid #a8dfa8;
            color: #38761d;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: var(--radius-input);
        }

        .file-upload-container {
            margin-top: 25px;
            border-top: 1px solid #e0d9cd;
            padding-top: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-content">
        <div class="logo">
            <img src="uploads/logo_iw.png" alt="Logo L & A">
        </div>
        <button class="menu-toggle" id="menuToggle" aria-label="Abrir Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="menu" id="menu">
            <a href="movimentacoes.php">Movimentação</a>
            <a href="produtos.php">Produtos</a>
            <a href="cadastro_produtos.php" class="active">Adicionar Produtos</a>
            <a href="logout.php">Sair</a>
        </div>
    </div>
</nav>

<div class="page-content">
    <div class="header-form">
        <h1>Novo Produto</h1>
        <p>Preencha os dados do produto para adicionar ao estoque.</p>
    </div>

    <?php if(isset($mensagem)) echo "<p class='mensagem'>$mensagem</p>"; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <h2>Informações do Produto</h2>

            <div class="form-group">
                <label>Nome do Produto</label>
                <input type="text" name="nome" placeholder="Ex.: Camiseta básica branca" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <textarea name="descricao" placeholder="Descreva o produto..." required></textarea>
            </div>

            <div class="form-group half-width">
                <label>Preço (R$)</label>
                <input type="text" name="preco" value="R$ 0,00" required>
            </div>

            <div class="form-group half-width">
                <label>Estoque Inicial</label>
                <input type="number" name="estoque" value="0" min="0" required>
            </div>

            <div class="file-upload-container">
                <label>Imagem do Produto</label>
                <input type="file" name="imagem" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit">Cadastrar Produto</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('menu');

    menuToggle.addEventListener('click', function() {
        // Alterna a classe 'show' no menu
        navMenu.classList.toggle('show');
        
        // Altera o ícone do hambúrguer para 'x'
        const icon = menuToggle.querySelector('i');
        if (navMenu.classList.contains('show')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
            menuToggle.setAttribute('aria-label', 'Fechar Menu');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
            menuToggle.setAttribute('aria-label', 'Abrir Menu');
        }
    });
    
    // Fechar o menu ao clicar em um link (opcional, mas recomendado para mobile)
    const menuLinks = navMenu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navMenu.classList.contains('show')) {
                navMenu.classList.remove('show');
                // Reinicia o ícone
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
                menuToggle.setAttribute('aria-label', 'Abrir Menu');
            }
        });
    });
});
</script>

</body>
</html>
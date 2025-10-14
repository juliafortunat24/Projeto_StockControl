<?php
session_start();
include 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Produto selecionado (via GET)
$id_produto = $_GET['id'] ?? null;

// Busca todos os produtos para o filtro
$stmt = $pdo->query("SELECT id_produto, nome_produto FROM produtos ORDER BY nome_produto ASC");
$lista_produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Se nenhum produto foi selecionado, pega o primeiro da lista
if (!$id_produto && !empty($lista_produtos)) {
    $id_produto = $lista_produtos[0]['id_produto'];
}

// Busca informações do produto
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id_produto = ?");
$stmt->execute([$id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo "Produto não encontrado!";
    exit;
}

// Se enviou comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
    $comentario = $_POST['comentario'];
    $id_usuario = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO comentarios (id_produto, id_usuario, comentario, data_hora) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$id_produto, $id_usuario, $comentario]);

    header("Location: comentarios.php?id=" . $id_produto);
    exit;
}

// Busca comentários do produto selecionado
$stmt2 = $pdo->prepare("SELECT c.comentario, u.nome_usuario, c.data_hora 
                         FROM comentarios c 
                         JOIN usuarios u ON c.id_usuario = u.id_usuario 
                         WHERE c.id_produto = ? 
                         ORDER BY c.data_hora DESC");
$stmt2->execute([$id_produto]);
$comentarios = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Contador de comentários
$total_comentarios = count($comentarios);

// Preço formatado
$preco_formatado = 'R$ ' . number_format((float)$produto['preco'], 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comentários - <?= htmlspecialchars($produto['nome_produto']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Variáveis de cor (IDÊNTICAS) */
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
            background-color: var(--cor-fundo-pagina);
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--cor-texto);
        }

        /* ------------------------------------------- */
        /* --- Navbar (IDÊNTICA) --- */
        /* ------------------------------------------- */
         .navbar {
            width: 100%;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); 
            border-bottom: 1px solid var(--cor-borda);
            margin-bottom: 25px; 
        }
        .navbar-content {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: flex-start; 
            align-items: center;
            padding: 15px 0; 
        }
        
        .nav-left-group {
            display: flex;
            align-items: center;
        }
        .logo img {
            height: 30px; 
            vertical-align: middle;
        }
        .logo {
            margin-right: 25px; 
        }

        .menu {
            display: flex;
            gap: 20px; 
        }
        .menu a {
            color: #555;
            text-decoration: none;
            font-weight: 500;
            padding-bottom: 5px; 
            border-bottom: 2px solid transparent;
            transition: all 0.2s ease;
            font-size: 16px;
        }
        .menu a:hover {
            color: var(--cor-destaque);
            border-bottom-color: var(--cor-destaque);
        }
        /* Definição de ativo para o link de produtos */
        .menu a.active-produtos {
            font-weight: bold;
            color: var(--cor-texto); 
            border-bottom: 2px solid var(--cor-destaque); 
        }


        /* --- Container Principal --- */
        .container {
            max-width: 800px;
            margin: 0 auto 50px; 
            padding: 0 20px;
        }
        
        /* --- NOVO: Header de detalhes do produto --- */
        .product-header {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0e9e1;
        }
        .product-info h2 {
            font-size: 26px;
            color: var(--cor-destaque);
            margin: 0 0 5px 0;
        }
        .product-info p {
            margin: 0;
            font-size: 16px;
            color: #555;
        }
        .product-info .price {
            font-size: 20px;
            font-weight: bold;
            color: var(--cor-texto);
            margin-top: 10px;
        }
        .product-header img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--radius-input);
            border: 1px solid var(--cor-borda);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .comment-count {
            display: block;
            margin-top: 5px;
            font-size: 14px;
            color: #777;
        }
        
        /* --- Estilos de Filtro (Dropdown) --- */
        .filtro {
            background-color: var(--cor-card);
            padding: 15px 20px;
            border-radius: var(--radius-card);
            margin-bottom: 30px;
            border: 1px solid #f5eddf;
            display: flex; /* Alinha o botão de voltar */
            justify-content: space-between;
            align-items: center;
        }
        .filtro form {
            display: flex;
            align-items: center;
        }
        .filtro label {
            font-weight: 600;
            color: var(--cor-texto);
            margin-right: 10px;
        }
        .filtro select {
            padding: 8px 10px;
            border-radius: var(--radius-input);
            border: 1px solid var(--cor-borda-input);
            font-size: 15px;
            background-color: white;
            cursor: pointer;
        }
        
        /* Botão de Voltar (NOVO) */
        .btn-voltar {
            text-decoration: none;
            background-color: #f0f0f0;
            color: var(--cor-texto);
            padding: 8px 15px;
            border-radius: var(--radius-input);
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        .btn-voltar:hover {
            background-color: #e0e0e0;
        }


        /* --- Estilos de Comentário --- */
        .comentarios-lista {
            margin-top: 30px;
        }
        .comentario {
            background-color: white;
            padding: 15px;
            border-radius: var(--radius-card);
            border: 1px solid var(--cor-borda);
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }
        .comentario p {
            margin: 0;
            font-size: 15px;
            line-height: 1.5;
        }
        .comentario strong {
            color: var(--cor-destaque);
            font-weight: 700;
            font-size: 14px;
        }
        .comentario .meta {
            font-size: 12px;
            color: #888;
            display: inline-block; /* Mudado de block para inline-block */
            margin-left: 10px;
        }
        
        /* --- Formulário de Novo Comentário --- */
        h3 {
            font-size: 20px;
            margin-top: 30px;
            color: var(--cor-texto);
            padding-bottom: 5px;
            border-bottom: 1px dashed #ddd;
        }

        form textarea {
            width: 100%;
            min-height: 100px;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid var(--cor-borda-input);
            border-radius: var(--radius-input);
            box-sizing: border-box;
            resize: vertical;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        form textarea:focus {
            border-color: var(--cor-destaque);
            outline: none;
        }
        
        form button[type="submit"] {
            padding: 10px 20px;
            background-color: var(--cor-destaque);
            color: white;
            border: none;
            border-radius: var(--radius-input);
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        form button[type="submit"]:hover {
            background-color: #7e5f4a; 
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-content">
        <div class="nav-left-group">
            <div class="logo">
                <img src="uploads/logo_iw.png" alt="Logo L & A">
            </div>
            <div class="menu">
                <a href="inicio.php">Produtos</a>
                <a href="logout.php">Sair</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    
    <div class="product-header">
        <?php 
        $caminho_imagem = "uploads/" . $produto['imagem'];
        $imagem_existe = !empty($produto['imagem']) && file_exists(__DIR__ . "/" . $caminho_imagem);
        ?>
        <img src="<?= $imagem_existe ? htmlspecialchars($caminho_imagem) : 'uploads/default.png' ?>" 
             alt="<?= htmlspecialchars($produto['nome_produto']) ?>">

        <div class="product-info">
            <h2><i class="fas fa-comments"></i> Comentários sobre <?= htmlspecialchars($produto['nome_produto']) ?></h2>
            <p>
                <span class="price">Preço: <?= $preco_formatado ?></span>
                <span class="comment-count">
                    <i class="fas fa-reply-all"></i> Total de Comentários: **<?= $total_comentarios ?>**
                </span>
            </p>
        </div>
    </div>

    <div class="filtro">
        <form method="GET" action="comentarios.php">
            <label for="id"><i class="fas fa-filter"></i> Trocar Produto:</label>
            <select name="id" id="id" onchange="this.form.submit()">
                <?php foreach ($lista_produtos as $p): ?>
                    <option value="<?= $p['id_produto'] ?>" <?= $p['id_produto'] == $id_produto ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nome_produto']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        
        <a href="inicio.php" class="btn-voltar">
            <i class="fas fa-arrow-left"></i> Voltar para Produtos
        </a>
    </div>

    <div class="comentarios-lista">
        <?php if (!empty($comentarios)): ?>
            <?php foreach($comentarios as $com): 
                // Formata a data
                $data_formatada = (new DateTime($com['data_hora']))->format('d/m/Y H:i');
            ?>
                <div class="comentario">
                    <p>
                        <strong><i class="fas fa-user-circle"></i> <?= htmlspecialchars($com['nome_usuario']) ?></strong> 
                        <span class="meta"><i class="far fa-clock"></i> <?= $data_formatada ?></span>
                    </p>
                    <p style="margin-top: 8px;"><?= nl2br(htmlspecialchars($com['comentario'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="comentario" style="text-align: center; color: #888;">
                <p><i class="fas fa-info-circle"></i> Nenhum comentário ainda para este produto.</p>
            </div>
        <?php endif; ?>
    </div>

    <h3><i class="fas fa-paper-plane"></i> Adicionar Novo Comentário</h3>
    <form method="POST">
        <textarea name="comentario" placeholder="Escreva seu comentário..." required></textarea>
        <br>
        <button type="submit"><i class="fas fa-plus"></i> Enviar Comentário</button>
    </form>
</div>

</body>
</html>
<?php
session_start();
include 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id_produto = $_GET['id'] ?? null;
$stmt = $pdo->query("SELECT id_produto, nome_produto FROM produtos ORDER BY nome_produto ASC");
$lista_produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$id_produto && !empty($lista_produtos)) {
    $id_produto = $lista_produtos[0]['id_produto'];
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id_produto = ?");
$stmt->execute([$id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$produto) {
    echo "Produto não encontrado!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
    $comentario = $_POST['comentario'];
    $id_usuario = $_SESSION['usuario_id'];
    $stmt = $pdo->prepare("INSERT INTO comentarios (id_produto, id_usuario, comentario, data_hora) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$id_produto, $id_usuario, $comentario]);
    header("Location: comentarios_adm.php?id=" . $id_produto);
    exit;
}

$stmt2 = $pdo->prepare("SELECT c.comentario, u.nome_usuario, c.data_hora 
                             FROM comentarios c 
                             JOIN usuarios u ON c.id_usuario = u.id_usuario 
                             WHERE c.id_produto = ? 
                             ORDER BY c.data_hora DESC");
$stmt2->execute([$id_produto]);
$comentarios = $stmt2->fetchAll(PDO::FETCH_ASSOC);
$total_comentarios = count($comentarios);
$preco_formatado = 'R$ ' . number_format((float)$produto['preco'], 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Comentários - <?= htmlspecialchars($produto['nome_produto']) ?></title>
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
    background-color: var(--cor-fundo-pagina);
    font-family: 'Arial', sans-serif;
    margin: 0;
    color: var(--cor-texto);
}

/* ================= NAVBAR (PADRONIZADO) ================= */
.navbar {
    width: 100%;
    background-color: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    border-bottom: 1px solid var(--cor-borda);
    position: sticky; /* Sticky para mobile */
    top: 0;
    z-index: 1000;
}
.navbar-content {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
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
    padding-bottom: 5px;
    border-bottom: 2px solid transparent;
    transition: all 0.2s ease;
}
.menu a:hover {
    color: var(--cor-destaque);
    border-bottom-color: var(--cor-destaque);
}
.menu a.active {
    font-weight: bold;
    border-bottom: 2px solid var(--cor-destaque);
}

/* NOVO: Botão hamburguer (Font Awesome) */
.menu-toggle {
    display: none; /* Esconder por padrão */
    background: none;
    border: none;
    font-size: 24px;
    color: var(--cor-texto);
    cursor: pointer;
    padding: 5px;
}

/* ================= RESPONSIVIDADE (AJUSTADO) ================= */
@media (max-width: 768px) {
    .menu-toggle {
        display: block; /* Mostrar o botão Hambúrguer */
    }

    .navbar-content {
        padding: 10px 5%; /* Ajuste o padding no mobile */
    }

    .menu {
        display: none; /* Esconde o menu por padrão */
        position: absolute;
        top: 55px; /* Altura do topo da navbar */
        left: 0;
        width: 100%; 
        background-color: #fff;
        flex-direction: column;
        align-items: center;
        gap: 0; /* Removido gap para usar padding interno no link */
        padding: 10px 0;
        border-top: 1px solid var(--cor-borda);
        box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
    }
    .menu a {
        font-size: 17px;
        width: 90%; /* Ajustado para melhor toque */
        text-align: left;
        padding: 10px 5%;
        border-bottom: 1px solid #eee;
    }
    .menu.show { /* Classe controlada pelo JavaScript */
        display: flex;
    }

    .product-header {
        flex-direction: column;
        text-align: center;
    }

    .filtro {
        flex-direction: column;
        align-items: stretch;
    }
    .filtro form {
        width: 100%;
    }
    .filtro select {
        width: 100%;
        margin-top: 5px;
    }
    .btn-voltar {
        width: 100%;
        text-align: center;
        margin-top: 10px;
    }
}

/* ================= CONTEÚDO ================= */
.container {
    max-width: 800px;
    margin: 30px auto 60px;
    padding: 0 20px;
}
.product-header {
    display: flex;
    align-items: center;
    gap: 20px;
    border-bottom: 2px solid #f0e9e1;
    padding-bottom: 15px;
    margin-bottom: 20px;
}
.product-header img {
    width: 80px;
    height: 80px;
    border-radius: var(--radius-input);
    object-fit: cover;
    border: 1px solid var(--cor-borda);
}
.product-info h2 {
    color: var(--cor-destaque);
    margin: 0 0 5px;
    font-size: 22px;
}
.product-info .price {
    font-size: 18px;
    font-weight: bold;
}
.comment-count {
    font-size: 14px;
    color: #777;
}

/* ================= FILTRO ================= */
.filtro {
    background-color: var(--cor-card);
    border-radius: var(--radius-card);
    padding: 15px;
    border: 1px solid #f5eddf;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 10px;
}
.filtro select {
    padding: 8px 10px;
    border-radius: var(--radius-input);
    border: 1px solid var(--cor-borda-input);
}
.btn-voltar {
    text-decoration: none;
    background-color: #f0f0f0;
    color: var(--cor-texto);
    padding: 8px 15px;
    border-radius: var(--radius-input);
    font-size: 14px;
    display: inline-flex; /* Garante que os ícones funcionem bem */
    align-items: center;
    gap: 5px;
}
.btn-voltar:hover {
    background-color: #e0e0e0;
}

/* ================= COMENTÁRIOS ================= */
.comentario {
    background-color: white;
    padding: 15px;
    border-radius: var(--radius-card);
    border: 1px solid var(--cor-borda);
    margin-bottom: 15px;
}
.comentario strong {
    color: var(--cor-destaque);
}
.meta {
    font-size: 12px;
    color: #888;
    margin-left: 10px;
}
form textarea {
    width: 100%;
    min-height: 100px;
    border-radius: var(--radius-input);
    padding: 10px;
    border: 1px solid var(--cor-borda-input);
}
form button {
    background-color: var(--cor-destaque);
    color: white;
    border: none;
    border-radius: var(--radius-input);
    padding: 10px 20px;
    margin-top: 10px;
    cursor: pointer;
    display: inline-flex; /* Garante que os ícones funcionem bem */
    align-items: center;
    gap: 5px;
}
form button:hover {
    background-color: #7e5f4a;
}

</style>
</head>

<body>
<nav class="navbar">
    <div class="navbar-content">
        <div class="logo">
            <img src="uploads/logo_iw.png" alt="Logo">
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

<div class="container">
    <div class="product-header">
        <?php 
        $caminho_imagem = "uploads/" . $produto['imagem'];
        $imagem_existe = !empty($produto['imagem']) && file_exists(__DIR__ . "/" . $caminho_imagem);
        ?>
        <img src="<?= $imagem_existe ? htmlspecialchars($caminho_imagem) : 'uploads/placeholder.png' ?>" 
             alt="<?= htmlspecialchars($produto['nome_produto']) ?>">
        <div class="product-info">
            <h2><i class="fas fa-comments"></i> Comentários sobre <?= htmlspecialchars($produto['nome_produto']) ?></h2>
            <p class="price">Preço: <?= $preco_formatado ?></p>
            <span class="comment-count"><i class="fas fa-reply-all"></i> Total de Comentários: <?= $total_comentarios ?></span>
        </div>
    </div>

    <div class="filtro">
        <form method="GET">
            <label for="id"><i class="fas fa-filter"></i> Trocar Produto:</label>
            <select name="id" id="id" onchange="this.form.submit()">
                <?php foreach ($lista_produtos as $p): ?>
                    <option value="<?= $p['id_produto'] ?>" <?= $p['id_produto'] == $id_produto ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nome_produto']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="produtos.php" class="btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>
    </div>

    <?php if (!empty($comentarios)): ?>
        <?php foreach ($comentarios as $com): 
            $data_formatada = (new DateTime($com['data_hora']))->format('d/m/Y H:i');
        ?>
        <div class="comentario">
            <p><strong><i class="fas fa-user-circle"></i> <?= htmlspecialchars($com['nome_usuario']) ?></strong>
               <span class="meta"><i class="far fa-clock"></i> <?= $data_formatada ?></span></p>
            <p><?= nl2br(htmlspecialchars($com['comentario'])) ?></p>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; color:#888;">Nenhum comentário ainda.</p>
    <?php endif; ?>

    <h3><i class="fas fa-paper-plane"></i> Adicionar Novo Comentário</h3>
    <form method="POST">
        <textarea name="comentario" placeholder="Escreva seu comentário..." required></textarea>
        <button type="submit"><i class="fas fa-plus"></i> Enviar</button>
    </form>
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
    
    // Fechar o menu ao clicar em um link (opcional)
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
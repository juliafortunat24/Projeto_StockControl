<?php
session_start();
include 'conexao.php';

$is_admin = isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'admin';
$busca = $_GET['busca'] ?? '';

$sql = "SELECT id_produto, nome_produto, descricao, quantidade, preco, imagem FROM produtos WHERE 1=1";
$params = [];

if (!empty($busca)) {
    $sql .= " AND (nome_produto LIKE ? OR descricao LIKE ?)";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
}
$sql .= " ORDER BY id_produto DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Produtos - Catálogo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
:root {
    --cor-fundo-pagina: #fcfcfc;
    --cor-card: #fcf7f1;
    --cor-texto: #333;
    --cor-destaque: #a37c5f;
    --cor-borda: #eee;
    --cor-botao: #444;
    --radius-card: 12px;
}

/* ==================== BASE ==================== */
body {
    font-family: 'Arial', sans-serif;
    background-color: var(--cor-fundo-pagina);
    margin: 0;
    padding: 0;
    color: var(--cor-texto);
}

/* ==================== NAVBAR (PADRONIZADO) ==================== */
.navbar {
    width: 100%;
    background-color: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    border-bottom: 1px solid var(--cor-borda);
    position: sticky; /* Sticky para mobile */
    top: 0;
    z-index: 1000;
    margin-bottom: 40px; 
}
.navbar-content {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between; /* MODIFICADO: Para separar logo e menu/hambúrguer */
    align-items: center;
    padding: 15px 0;
}
.logo img {
    height: 35px;
}

/* --- Botão hamburguer (usando Font Awesome) --- */
.menu-toggle {
    display: none; /* Esconder por padrão */
    background: none;
    border: none;
    font-size: 24px;
    color: var(--cor-texto);
    cursor: pointer;
    padding: 5px;
}

/* --- Menu (Desktop) --- */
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
}
.menu .active {
    font-weight: bold;
    color: var(--cor-texto);
    border-bottom: 2px solid var(--cor-destaque);
}

/* --- Media Query para Mobile (Telas menores que 768px) --- */
@media (max-width: 768px) {
    .navbar-content {
        padding: 10px 5%; /* Ajuste o padding no mobile */
    }
    
    .menu-toggle {
        display: block; /* Mostrar o botão Hambúrguer */
    }
    
    .menu {
        display: none; /* Esconde o menu por padrão */
        flex-direction: column;
        position: absolute;
        top: 55px; /* Altura do topo da navbar */
        left: 0;
        width: 100%;
        background-color: #ffffff;
        box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
        border-top: 1px solid var(--cor-borda);
        padding: 10px 0;
    }

    .menu.menu-open { /* Classe controlada pelo JavaScript */
        display: flex; 
    }
    
    .menu a {
        width: auto;
        text-align: left;
        padding: 10px 5%;
        border-bottom: none; /* Remove a borda inferior */
        font-size: 18px;
    }
    
    /* CONTEÚDO PRINCIPAL RESPONSIVO */
    .main-container {
        width: 95%; /* Ajuste a largura do container principal */
        padding: 0 10px 40px;
    }
    
    .filter-form {
        flex-direction: column;
        gap: 10px;
    }
    .search-wrapper {
        width: 100%;
    }
}
/* ==================== FIM NAVBAR PADRONIZADO ==================== */

/* ==================== CONTEÚDO PRINCIPAL ==================== */
.main-container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 40px;
}
.page-title {
    text-align: center;
    font-size: 28px;
    font-weight: 500;
    margin-bottom: 30px;
}
.filter-form {
    display: flex;
    gap: 15px;
    margin-bottom: 40px;
    align-items: center;
}
.search-wrapper {
    position: relative;
    flex-grow: 1;
}
.search-wrapper i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
}
.filter-form input[type="text"] {
    width: 100%;
    padding: 10px 15px 10px 40px;
    border: 1px solid var(--cor-borda);
    border-radius: 8px;
    font-size: 15px;
    color: #555;
    height: 40px;
    background-color: white;
}

/* ==================== PRODUTOS ==================== */
.products-grid {
    display: grid;
    /* Permite que o grid mude para 1 coluna em telas muito pequenas */
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
    gap: 30px;
}

/* Ajuste para telas menores */
@media (max-width: 500px) {
    .products-grid {
        grid-template-columns: 1fr; /* Força 1 coluna em celulares pequenos */
        gap: 20px;
    }
    .product-card .actions {
        flex-direction: column; /* Coloca as ações em coluna */
        align-items: stretch;
    }
    .product-card .actions a {
        justify-content: center;
        padding: 5px 0;
        border: 1px solid #f0e9e1;
        border-radius: 4px;
        margin-bottom: 5px;
    }
}

.product-card {
    background-color: var(--cor-card);
    border-radius: var(--radius-card);
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border: 1px solid #f5eddf;
}
.product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}
.product-card h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 5px 0;
}
.product-card .description {
    font-size: 13px;
    color: #777;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.product-card .price {
    font-size: 18px;
    font-weight: bold;
    color: var(--cor-destaque);
    margin: 5px 0;
}
.product-card .stock {
    font-size: 12px;
    color: #555;
    margin-bottom: 10px;
    padding: 3px 0;
    border-top: 1px solid #f0e9e1;
    border-bottom: 1px solid #f0e9e1;
}
.product-card .actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #f0e9e1;
    padding-top: 10px;
    gap: 10px;
}
.product-card .actions a {
    text-decoration: none;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.product-card .actions a.edit { color: var(--cor-destaque); }
.product-card .actions a.delete { color: #cc0000; }
.product-card .actions a.comment-link { color: #3b5998; }
</style>
</head>

<body>
<nav class="navbar">
    <div class="navbar-content">
        <div class="logo">
            <img src="uploads/logo_iw.png" alt="Logo L & A">
        </div>

        <button class="menu-toggle" aria-label="Abrir Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="menu" id="nav-menu">
            <a href="movimentacoes.php">Movimentação</a>
            <a href="produtos.php" class="active">Produtos</a>
            <a href="cadastro_produtos.php">Adicionar Produtos</a>
            <a href="logout.php">Sair</a>
        </div>
    </div>
</nav>

<div class="main-container">
    <h1 class="page-title">Gerencie seu catálogo de produtos</h1>

    <form method="GET" class="filter-form">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="busca" placeholder="Buscar produtos..." 
                value="<?= htmlspecialchars($busca) ?>" onchange="this.form.submit()">
        </div>
        <button type="submit" style="display:none;">Filtrar</button>
    </form>

    <div class="products-grid">
        <?php if (empty($produtos)): ?>
            <p style="grid-column: 1 / -1; text-align:center; color:#888;">Nenhum produto encontrado.</p>
        <?php endif; ?>

        <?php foreach ($produtos as $produto): 
            $preco_limpo = str_replace(',', '.', $produto['preco']);
            $preco_formatado = 'R$ ' . number_format((float)$preco_limpo, 2, ',', '.');
            $status_display = ($produto['quantidade'] > 0) ? "Em Estoque" : "Esgotado";
            $urlImagem = !empty($produto['imagem']) ? "uploads/" . $produto['imagem'] : "uploads/placeholder.png";
        ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($urlImagem) ?>" alt="<?= htmlspecialchars($produto['nome_produto']) ?>">
            <h3><?= htmlspecialchars($produto['nome_produto']) ?></h3>
            <p class="description"><?= htmlspecialchars($produto['descricao']) ?></p>
            <p class="price"><?= $preco_formatado ?></p>
            <p class="stock">Estoque: <?= htmlspecialchars($produto['quantidade']) ?> (<?= $status_display ?>)</p>

            <?php if ($is_admin): ?>
            <div class="actions">
                <a href="editar_produto.php?id=<?= $produto['id_produto'] ?>" class="edit"><i class="fas fa-edit"></i> Editar</a>
                <a href="excluir_produto.php?id=<?= $produto['id_produto'] ?>" class="delete" onclick="return confirm('Tem certeza que deseja excluir este produto?');"><i class="fas fa-trash-alt"></i> Excluir</a>
                <a href="comentarios_adm.php?id=<?= $produto['id_produto'] ?>" class="comment-link"><i class="fas fa-comment-dots"></i> Comentários</a>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.getElementById('nav-menu');

    menuToggle.addEventListener('click', function() {
        // Alterna a classe 'menu-open' no menu
        navMenu.classList.toggle('menu-open');
        
        // Altera o ícone do hambúrguer para 'x'
        const icon = menuToggle.querySelector('i');
        if (navMenu.classList.contains('menu-open')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
            menuToggle.setAttribute('aria-label', 'Fechar Menu');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
            menuToggle.setAttribute('aria-label', 'Abrir Menu');
        }
    });
    
    // Fechar o menu ao clicar em um link
    const menuLinks = navMenu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navMenu.classList.contains('menu-open')) {
                navMenu.classList.remove('menu-open');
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
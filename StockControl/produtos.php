<?php
session_start();
include 'conexao.php';

// Verifica se está logado para exibir opções de admin e comentar
$is_admin = isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'admin';

// ----------------------------------------------------------------------
// 1. DADOS MOCKUP (Simulação dos dados, mantendo o formato original que causou o erro)
// ----------------------------------------------------------------------

$produtos_mockup = [
    [
        'id_produto' => 1,
        'nome_produto' => 'Camisa Oversized Branca',
        'descricao' => 'Camisa Oversized em algodão premium, perfeita para looks casuais e modernos.',
        'preco' => '89,90', // STRING com vírgula
        'quantidade' => 45,
        'status' => 'ativo',
        'imagem' => 'placeholder_tshirt.jpg', 
        'tamanhos' => ['P', 'M', 'G', 'GG'],
    ],
    [
        'id_produto' => 2,
        'nome_produto' => 'Vestido Midi Floral',
        'descricao' => 'Vestido midi com estampa floral delicada, ideal para ocasiões especiais.',
        'preco' => '189,90', // STRING com vírgula
        'quantidade' => 28,
        'status' => 'ativo',
        'imagem' => 'placeholder_dress.jpg', 
        'tamanhos' => ['PP', 'P', 'M', 'G'],
    ],
    [
        'id_produto' => 3,
        'nome_produto' => 'Short Jeans Destroyed',
        'descricao' => 'Short jeans com detalhes destroyed para um look despojado e atual.',
        'preco' => '67,90', // STRING com vírgula
        'quantidade' => 9,
        'status' => 'ativo',
        'imagem' => 'placeholder_shorts.jpg', 
        'tamanhos' => [36, 38, 40, 42],
    ],
    [
        'id_produto' => 4,
        'nome_produto' => 'Tênis Chunky Branco',
        'descricao' => 'Tênis chunky com plataforma, super confortável e estiloso.',
        'preco' => '199,90', // STRING com vírgula
        'quantidade' => 22,
        'status' => 'ativo',
        'imagem' => 'placeholder_tenis.jpg', 
        'tamanhos' => [35, 36, 37, 38],
    ],
    [
        'id_produto' => 5,
        'nome_produto' => 'Calça Jeans Mom Fit',
        'descricao' => 'Calça jeans mom fit de cintura alta, confortável e estilosa.',
        'preco' => '159,90', // STRING com vírgula
        'quantidade' => 32,
        'status' => 'ativo',
        'imagem' => 'placeholder_jeans.jpg', 
        'tamanhos' => [36, 38, 40, 42],
    ],
    [
        'id_produto' => 6,
        'nome_produto' => 'Saia Midi Plissada',
        'descricao' => 'Saia midi plissada elegante para diversas ocasiões.',
        'preco' => '129,90', // STRING com vírgula
        'quantidade' => 26,
        'status' => 'ativo',
        'imagem' => 'placeholder_skirt.jpg', 
        'tamanhos' => ['PP', 'P', 'M', 'G'],
    ],
];
// ----------------------------------------------------------------------
// 2. FIM DOS DADOS MOCKUP
// ----------------------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Produtos - Catálogo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Variáveis de cor IDÊNTICAS */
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
            color: var(--cor-texto);
        }

        /* --- Navbar (IDÊNTICA) --- */
        .navbar {
            width: 100%;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); 
            border-bottom: 1px solid var(--cor-borda);
            margin-bottom: 40px; 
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
    height: 30px; /* Ou o tamanho que você desejar */
    vertical-align: middle;
}
.logo {
    /* Pode remover o font-size e font-weight se for apenas imagem */
    margin-right: 25px; /* Manter o espaçamento */
}
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--cor-destaque);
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
        }
        .menu .active {
             font-weight: bold;
             color: var(--cor-texto); 
             border-bottom: 2px solid var(--cor-destaque); 
        }

        /* --- Layout Principal --- */
        .main-container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 40px;
        }
        
        .page-title {
            text-align: center;
            font-size: 32px;
            font-weight: 500;
            color: var(--cor-texto);
            margin: 0 0 40px 0;
        }

        /* --- Seção de Filtros --- */
        .filter-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            align-items: center;
        }

        .filter-bar input[type="text"],
        .filter-bar select {
            padding: 10px 15px;
            border: 1px solid var(--cor-borda); 
            border-radius: 8px; 
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            background-color: white;
            font-size: 15px;
            color: #555;
            height: 40px; 
            box-sizing: border-box;
            appearance: none; 
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="10" height="6" viewBox="0 0 10 6"><path fill="%23555" d="M0 0l5 6 5-6z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 35px;
        }
        
        .filter-bar input[type="text"] {
            flex-grow: 1; 
            background-image: none; 
        }

        .filter-bar .search-wrapper {
            position: relative;
            flex-grow: 1;
        }

        .filter-bar .search-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        
        .filter-bar input[type="text"] {
            padding-left: 40px; 
        }
        
        /* --- Grade de Produtos --- */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .product-card {
            background-color: var(--cor-card);
            border-radius: var(--radius-card);
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f5eddf; 
            position: relative;
            overflow: hidden;
            text-align: left;
        }

        .product-card .status-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: #a8dfa8; 
            color: #38761d;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 0 var(--radius-card) 0 var(--radius-card);
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            background-color: #ddd; 
        }

        .product-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px 0;
            color: var(--cor-texto);
        }
        
        .product-card .description {
            font-size: 13px;
            color: #777;
            margin: 0 0 10px 0;
            height: 30px; 
            overflow: hidden;
            text-overflow: ellipsis;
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

        .product-card .size-label {
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
        }

        .product-card .sizes span {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 5px;
            font-size: 12px;
            color: #555;
            background-color: white;
            cursor: pointer;
        }
        
        .product-card .comentarios-link {
            display: block;
            text-align: right;
            font-size: 13px;
            color: var(--cor-destaque);
            text-decoration: none;
            margin-top: 15px;
        }
        .product-card .comentarios-link:hover {
            text-decoration: underline;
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
                    <a href="movimentacoes.php">Gerenciamento</a>
                    <a href="produtos.php" class="active">Produtos</a>
                    <a href="cadastro_produtos.php">Adicionar Produtos</a>
                <a href="logout.php">Sair</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h1 class="page-title">Gerencie seu catálogo de produtos</h1>

        <div class="filter-bar">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="busca" placeholder="Buscar produtos...">
            </div>
            
            <select name="categoria">
                <option value="">Todas as categorias</option>
                <option value="camisetas">Camisetas</option>
                <option value="calcas">Calças</option>
                <option value="vestidos">Vestidos</option>
            </select>
            
            <select name="status">
                <option value="">Todos os status</option>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
            </select>
        </div>

        <div class="products-grid">
            
            <?php 
            $produtos = $produtos_mockup;
            
            foreach ($produtos as $produto): 
                // CORREÇÃO: Trata a string de preço para float antes de formatar
                $preco_float = str_replace(',', '.', $produto['preco']);
                $preco_formatado = 'R$ ' . number_format((float)$preco_float, 2, ',', '.'); // Conversão final para float garantida
            ?>
            
            <div class="product-card">
                <?php if ($produto['status'] == 'ativo'): ?>
                    <div class="status-badge">ativo</div>
                <?php endif; ?>

                <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome_produto']) ?>">

                <p class="size-label" style="font-size: 12px; margin: 0 0 2px 0;">Camisetas</p>

                <h3><?= htmlspecialchars($produto['nome_produto']) ?></h3>
                
                <p class="description"><?= htmlspecialchars($produto['descricao']) ?></p>

                <p class="price"><?= $preco_formatado ?></p>
                
                <p class="stock">Estoque: <?= htmlspecialchars($produto['quantidade']) ?></p>

                <p class="size-label">Tamanhos:</p>
                <div class="sizes">
                    <?php 
                    foreach ($produto['tamanhos'] as $tamanho):
                    ?>
                        <span><?= htmlspecialchars($tamanho) ?></span>
                    <?php endforeach; ?>
                </div>
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href='comentarios.php?id=<?= $produto['id_produto'] ?>' class="comentarios-link">Comentários...</a>
                <?php endif; ?>

            </div>
            
            <?php endforeach; ?>
            
        </div>

    </div>

</body>

</html>
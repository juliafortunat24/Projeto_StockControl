<?php
session_start();
include 'conexao.php'; // Certifique-se de que este arquivo inicializa a variável $pdo

// Verifica se é admin
$is_admin = isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'admin';

// ----------------------------------------------------------------------
// 1. LÓGICA DE BUSCA REAL E FILTROS (Apenas Busca por Nome/Descrição)
// ----------------------------------------------------------------------

// Inicializa variável de busca a partir da URL
$busca = $_GET['busca'] ?? '';

// SQL busca apenas as colunas existentes na sua tabela
$sql = "SELECT id_produto, nome_produto, descricao, quantidade, preco, imagem 
        FROM produtos 
        WHERE 1=1"; 

$params = [];

// Adiciona filtro de busca por nome ou descrição (Funcional)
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
    // Em caso de erro, use um array vazio
    $produtos = []; 
}

// ----------------------------------------------------------------------
// 2. FIM DA LÓGICA DE DADOS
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
            --cor-ativo: #38761d;
            --fundo-ativo: #a8dfa8;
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
        .logo {
            margin-right: 25px; 
        }
        .logo img {
            height: 30px; 
            vertical-align: middle;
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

        /* --- Seção de Filtros (APENAS BUSCA TEXTUAL) --- */
        .filter-form {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            align-items: center;
        }
        .filter-form input[type="text"] {
            padding: 10px 15px;
            border: 1px solid var(--cor-borda); 
            border-radius: 8px; 
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            background-color: white;
            font-size: 15px;
            color: #555;
            height: 40px; 
            box-sizing: border-box;
            /* Aumenta o comprimento da barra de pesquisa */
            width: 100%; 
        }
        .filter-form .search-wrapper {
            position: relative;
            /* Faz o wrapper preencher o espaço total */
            flex-grow: 1; 
        }
        .filter-form .search-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        .filter-form input[type="text"] {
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
            background-color: var(--fundo-ativo); 
            color: var(--cor-ativo);
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 0 var(--radius-card) 0 var(--radius-card);
            text-transform: uppercase;
        }
        .product-card .status-badge.inativo {
            background-color: #ffe0e0;
            color: #cc0000;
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
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 30px; 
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
            cursor: default;
        }

        /* Estilo para os 3 botões de Ação */
        .product-card .actions {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px solid #f0e9e1;
            gap: 15px; /* Espaçamento entre os botões */
        }
        /* Estilo base para todos os links de ação */
        .product-card .actions a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 60;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 0;
            transition: color 0.2s;
        }
        /* Estilo específico para Editar */
        .product-card .actions a.edit {
            color: var(--cor-destaque);
        }
        .product-card .actions a.edit:hover {
            color: #7a5e4d;
        }
        /* Estilo específico para Excluir */
        .product-card .actions a.delete {
            color: #cc0000;
        }
        .product-card .actions a.delete:hover {
            color: #a30000;
        }
        /* Estilo específico para Comentários (apenas <a>) */
        .product-card .actions a.comment-link {
            color: #3b5998; /* Cor que remete a um link/rede social */
            margin-left: auto; /* Empurra o link para a direita */
            font-weight: 500;
        }
        .product-card .actions a.comment-link:hover {
            color: #2d4576;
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
                    <a href="movimentacoes.php">Movimentação</a>
                    <a href="produtos.php" class="active">Produtos</a>
                    <a href="cadastro_produtos.php">Adicionar Produtos</a>
                    <a href="logout.php">Sair</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h1 class="page-title">Gerencie seu catálogo de produtos</h1>

        <form method="GET" class="filter-form">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="busca" placeholder="Buscar produtos..." value="<?= htmlspecialchars($busca) ?>" onchange="this.form.submit()">
            </div>
            
            <button type="submit" style="display:none;">Filtrar</button>
        </form>

        <div class="products-grid">
            
            <?php if (empty($produtos)): ?>
                <p style="grid-column: 1 / -1; text-align: center; color: #888;">Nenhum produto encontrado. Tente ajustar a busca.</p>
            <?php endif; ?>
            
            <?php 
            foreach ($produtos as $produto): 
                // CORREÇÃO FUNCIONAL do number_format para o campo 'preco'
                $preco_limpo = str_replace(',', '.', $produto['preco']);
                $preco_formatado = 'R$ ' . number_format((float)$preco_limpo, 2, ',', '.');
                
                // Simulação do status e tamanhos (já que não estão na tabela)
                $status_display = ($produto['quantidade'] > 0) ? "Em Estoque" : "Esgotado";
                $status_class = ($produto['quantidade'] > 0) ? "ativo" : "inativo";
                $tamanhos_mockup = ['P', 'M', 'G']; 
            ?>
            
            <div class="product-card">
                <div class="status-badge <?= $status_class ?>"><?= $status_display ?></div>

                <?php 
                $urlImagem = !empty($produto['imagem']) ? "uploads/" . $produto['imagem'] : "uploads/placeholder.png"; 
                ?>
                <img src="<?= htmlspecialchars($urlImagem) ?>" alt="<?= htmlspecialchars($produto['nome_produto']) ?>">

                <p class="size-label" style="font-size: 12px; margin: 0 0 2px 0;">Sem Categoria</p>

                <h3><?= htmlspecialchars($produto['nome_produto']) ?></h3>
                
                <p class="description"><?= htmlspecialchars($produto['descricao']) ?></p>

                <p class="price"><?= $preco_formatado ?></p>
                
                <p class="stock">Estoque: <?= htmlspecialchars($produto['quantidade']) ?></p>

                <p class="size-label">Tamanhos:</p>
                <div class="sizes">
                    <?php foreach ($tamanhos_mockup as $tamanho): ?>
                        <span><?= htmlspecialchars($tamanho) ?></span>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($is_admin): ?>
                    <div class="actions">
                        <a href='editar_produto.php?id=<?= $produto['id_produto'] ?>' class="edit">
                            <i class="fas fa-edit"></i> Editar
                        </a> 
                        
                        <a href='excluir_produto.php?id=<?= $produto['id_produto'] ?>' class="delete" onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                            <i class="fas fa-trash-alt"></i> Excluir
                        </a>

                        <a href='comentarios_adm.php?id=<?= $produto['id_produto'] ?>' class="comment-link">
                            <i class="fas fa-comment-dots"></i> Comentários
                        </a>
                    </div>
                <?php endif; ?>

            </div>
            
            <?php endforeach; ?>
            
        </div>

    </div>

</body>

</html>
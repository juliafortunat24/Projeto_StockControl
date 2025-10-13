<?php
session_start();

// Supondo que 'conexao.php' e a verificação de login ainda existam.
// include 'conexao.php'; 

// Verifica se está logado (mantendo a lógica de segurança)
if (!isset($_SESSION['usuario_id'])) {
    // Para fins de demonstração, vou comentar o redirecionamento.
    // header("Location: login.php");
    // exit;
}

// ----------------------------------------------------------------------
// 1. DADOS MOCKUP (Simulação dos dados reais que viriam do banco de dados)
// ----------------------------------------------------------------------

// A. Cartões de Resumo (Mockup)
$resumo = [
    'total_produtos' => 32,
    'produtos_ativos' => 32,
    'valor_estoque' => 'R$ 29.310,70',
    'alertas_estoque' => 1,
];

// B. Alertas de Estoque Baixo (Mockup)
$alertas = [
    ['nome' => 'Shorts Jeans', 'unidades' => 0]
];

// C. Produtos em Destaque (Mockup)
$destaques = [
    [
        'nome' => 'Camisa Oversized Branca',
        'categoria' => 'Camisetas',
        'preco' => 'R$ 89,90',
        'imagem_url' => 'placeholder_camisa.jpg' // Substitua pela sua URL real
    ],
    [
        'nome' => 'Vestido Midi Floral',
        'categoria' => 'Vestidos',
        'preco' => 'R$ 99,90',
        'imagem_url' => 'placeholder_vestido.jpg' // Substitua pela sua URL real
    ],
    [
        'nome' => 'Jaqueta Jeans Oversized',
        'categoria' => 'Casacos',
        'preco' => 'R$ 189,90',
        'imagem_url' => 'placeholder_jaqueta.jpg' // Substitua pela sua URL real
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
    <title>Dashboard - Gerenciamento</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Variáveis de cor IDÊNTICAS */
        :root {
            --cor-fundo-pagina: #fcfcfc; /* Fundo mais claro */
            --cor-card: #fcf7f1;        /* Fundo do card (Bege/Pêssego) */
            --cor-texto: #333;
            --cor-destaque: #a37c5f;    /* Cor de destaque suave (logo, sublinhado) */
            --cor-borda: #eee;
            --cor-borda-input: #ccc;
            --cor-botao: #444;          /* Botão escuro */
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

        /* --- Navbar (IDÊNTICA em ambas as páginas) --- */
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
            justify-content: flex-start; /* Alinha o grupo à esquerda */
            align-items: center;
            padding: 15px 0; 
        }
        
        /* Grupo Esquerdo: Logo e Menu */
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
            margin-right: 25px; /* Espaço entre o Logo e o Menu */
        }

        .menu {
            display: flex;
            gap: 20px; /* Espaço reduzido entre os links */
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
        /* Item ativo */
        .menu .active {
             font-weight: bold;
             color: var(--cor-texto); 
             border-bottom: 2px solid var(--cor-destaque); 
        }

        /* --- Dashboard Container --- */
        .dashboard-container {
            padding: 0 40px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* --- Estilo de Cartão Genérico (Base) --- */
        .card {
            background-color: var(--cor-card); 
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: none; 
            margin-bottom: 25px;
            border: 1px solid #f5eddf; /* Borda suave */
        }
        
        /* --- 1. Grade de Resumo (Topo) --- */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            display: flex;
            flex-direction: column;
            padding: 20px;
            background-color: var(--cor-card); 
            border-radius: var(--radius-card);
            text-align: left;
            min-height: 100px;
            border: 1px solid #f5eddf; /* Adicionado para consistência */
        }
        .summary-card p {
            font-size: 14px;
            color: #555;
            margin: 0;
        }
        .summary-card h2 {
            font-size: 28px;
            font-weight: bold;
            color: var(--cor-texto);
            margin: 5px 0 0;
        }
        .summary-card .icon-box {
            align-self: flex-start;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 20px;
        }
        /* Cores específicas dos ícones (mantendo o estilo da imagem original) */
        .summary-card:nth-child(1) .icon-box { background-color: rgba(163, 124, 95, 0.1); color: #a37c5f; } 
        .summary-card:nth-child(2) .icon-box { background-color: rgba(230, 167, 125, 0.1); color: #e6a77d; } 
        .summary-card:nth-child(3) .icon-box { background-color: rgba(255, 165, 0, 0.1); color: orange; } 
        .summary-card:nth-child(4) .icon-box { background-color: rgba(255, 0, 0, 0.1); color: #ff6384; } 

        /* --- 2. Layout Inferior (Gráfico + Alertas) --- */
        .main-content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr; /* 2/3 para Gráfico, 1/3 para Alertas */
            gap: 20px;
            margin-bottom: 25px;
        }
        /* Card de Alertas (mantido, mas removido do código final conforme pedido anterior, mas incluído aqui para a estrutura completa do dashboard) */
        .alert-card {
            padding: 20px;
            /* Já usa a classe .card */
        }
        .alert-card h3 {
            margin-top: 0;
            display: flex;
            align-items: center;
            color: var(--cor-texto);
            font-weight: 500;
        }
        .alert-item {
            /* ... estilos do alerta ... */
        }

        /* --- 3. Produtos em Destaque (Lista inferior) --- */
        .featured-products-section {
            padding: 25px;
            margin-bottom: 0; 
        }
        .featured-products-section h3 {
            font-weight: 600;
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .featured-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0e9e1;
            transition: background-color 0.2s;
        }
        /* ... outros estilos de destaque ... */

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
                <a href="movimentacoes.php" class="active">Gerenciamento</a>
                <a href="produtos.php">Produtos</a>
                <a href="cadastro_produtos.php">Adicionar Produtos</a>
                <a href="logout.php">Sair</a>
            </div>
        </div>
        </div>
</nav>

<div class="dashboard-container">

    <div class="summary-grid">
        
        <div class="summary-card">
            <div class="icon-box"><i class="fas fa-box-open"></i></div>
            <p>Total de produtos</p>
            <h2><?= htmlspecialchars($resumo['total_produtos']) ?></h2>
        </div>
        
        <div class="summary-card">
            <div class="icon-box"><i class="fas fa-chart-line"></i></div>
            <p>Produtos Ativos</p>
            <h2><?= htmlspecialchars($resumo['produtos_ativos']) ?></h2>
        </div>
        
        <div class="summary-card">
            <div class="icon-box"><i class="fas fa-dollar-sign"></i></div>
            <p>Valor em Estoque</p>
            <h2><?= htmlspecialchars($resumo['valor_estoque']) ?></h2>
        </div>
        
        <div class="summary-card">
            <div class="icon-box"><i class="fas fa-exclamation-triangle"></i></div>
            <p>Alertas de Estoque</p>
            <h2><?= htmlspecialchars($resumo['alertas_estoque']) ?></h2>
        </div>
        
    </div>

    <div class="card alert-card">
        <h3><i class="fas fa-exclamation-triangle"></i> Alertas de estoque baixa</h3>
        
        <?php foreach ($alertas as $alerta): ?>
            <div class="alert-item">
                <p><?= htmlspecialchars($alerta['nome']) ?></p>
                <span class="unit-count" style="background-color: #ff6384; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                    <?= htmlspecialchars($alerta['unidades']) ?> unit
                </span>
            </div>
        <?php endforeach; ?>
        
    </div>
    
    <div class="featured-products-section card">
        <h3><i class="fas fa-star" style="color: gold;"></i> Produtos em destaque</h3>
        
        <?php foreach ($destaques as $item): ?>
            <div class="featured-item">
                <img src="<?= htmlspecialchars($item['imagem_url']) ?>" alt="<?= htmlspecialchars($item['nome']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; margin-right: 15px; background-color: #ccc;">
                
                <div class="details">
                    <p class="name" style="font-weight: 600; margin: 0;"><?= htmlspecialchars($item['nome']) ?></p>
                    <p class="category" style="font-size: 13px; color: #888; margin: 2px 0;"><?= htmlspecialchars($item['categoria']) ?></p>
                    <p class="price" style="font-weight: bold; color: var(--cor-destaque); margin: 0; font-size: 16px;"><?= htmlspecialchars($item['preco']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        
    </div>

</div>

</body>
</html>
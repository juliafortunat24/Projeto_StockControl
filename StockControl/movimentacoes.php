<?php
session_start();
include 'conexao.php'; // Inclui a conexão PDO

// Verifica se usuário é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: produtos.php");
    exit;
}

// ----------------------------------------------------------------------
// 1. LÓGICA DE BUSCA REAL NO BANCO DE DADOS
// ----------------------------------------------------------------------

// A. Cartões de Resumo (Baseado nos dados do dashboard original, mas simplificados)
try {
    // 1. Total de Produtos
    $stmt = $pdo->query("SELECT COUNT(id_produto) as total FROM produtos");
    $total_produtos = $stmt->fetchColumn() ?? 0;
    
    // 2. Valor Total em Estoque
    $stmt = $pdo->query("SELECT SUM(preco * quantidade) as total_valor FROM produtos");
    $valor_estoque_float = $stmt->fetchColumn() ?? 0.00;
    $valor_estoque = 'R$ ' . number_format((float)$valor_estoque_float, 2, ',', '.');
    
    // 3. Alertas de Estoque (Produtos com 5 ou menos unidades, simulação baseada na imagem)
    $stmt = $pdo->query("SELECT COUNT(id_produto) as total_alertas FROM produtos WHERE quantidade > 0 AND quantidade <= 5");
    $alertas_estoque = $stmt->fetchColumn() ?? 0;

    $resumo = [
        'total_produtos' => $total_produtos,
        'valor_estoque' => $valor_estoque,
        'alertas_estoque' => $alertas_estoque,
    ];

} catch (PDOException $e) {
    // Fallback em caso de erro no BD
    $resumo = [
        'total_produtos' => 'ERRO',
        'valor_estoque' => 'ERRO',
        'alertas_estoque' => 'ERRO',
    ];
}


// B. Alertas de Estoque Baixo (Produtos com 5 ou menos unidades, simulação)
try {
    $stmt = $pdo->query("SELECT nome_produto, quantidade FROM produtos WHERE quantidade > 0 AND quantidade <= 5 ORDER BY quantidade ASC");
    $alertas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $alertas = [];
}

// D. LOG DE ATIVIDADES (USANDO movimentacoes, usuarios e produtos)
try {
    $sql_logs = "
        SELECT 
            m.acao, 
            m.data_hora, 
            m.detalhes,
            u.nome_usuario,  /* Campo 'nome_usuario' da tabela 'usuarios' */
            p.nome_produto   /* Campo 'nome_produto' da tabela 'produtos' */
        FROM 
            movimentacoes m
        LEFT JOIN 
            produtos p ON m.id_produto = p.id_produto
        LEFT JOIN 
            usuarios u ON m.usuario_id = u.id_usuario /* JOIN usando a chave 'usuario_id' */
        ORDER BY 
            m.data_hora DESC 
        LIMIT 10
    ";
    $stmt = $pdo->query($sql_logs);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em produção, você registraria este erro em um arquivo de log
    // echo "Erro ao carregar logs: " . $e->getMessage(); 
    $logs = [];
}


// ----------------------------------------------------------------------
// 2. FIM DA LÓGICA DE DADOS
// ----------------------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Dashboard - Gerenciamento</title>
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
            --cor-criado: #4CAF50; /* Verde */
            --cor-editado: #FFC107; /* Amarelo */
            --cor-excluido: #F44336; /* Vermelho */
        }

        body {
            background-color: var(--cor-fundo-pagina);
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--cor-texto);
        }

        /* --- Navbar (CSS MODIFICADO PARA HAMBÚRGUER) --- */
        .navbar {
            width: 100%;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); 
            border-bottom: 1px solid var(--cor-borda);
            margin-bottom: 40px; 
            position: sticky; /* Opcional: para fixar no topo */
            top: 0;
            z-index: 1000;
        }
        .navbar-content {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between; /* MODIFICADO para alinhar logo/hambúrguer e menu */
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

        /* Menu para desktop */
        .menu {
            display: flex;
            gap: 20px; 
            /* Para o mobile, o JS irá manipular a classe 'menu-open' */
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
        .menu a:hover, .menu .active {
            color: var(--cor-destaque);
        }
        .menu .active {
            font-weight: bold;
            color: var(--cor-texto); 
            border-bottom: 2px solid var(--cor-destaque); 
        }
        
        /* Botão Hambúrguer (Escondido por padrão, visível no mobile) */
        .menu-toggle {
            display: none; /* Esconder no desktop */
            background: none;
            border: none;
            font-size: 24px;
            color: var(--cor-texto);
            cursor: pointer;
            padding: 5px;
        }

        /* --- MEDIA QUERIES PARA RESPONSIVIDADE --- */
        
        /* Mobile (Telas menores que 768px) */
        @media (max-width: 768px) {
            
            /* 1. Navbar: Menu Hambúrguer */
            .navbar-content {
                justify-content: space-between; /* Para colocar logo e botão separados */
                padding: 10px 5%; /* Padding em % para mobile */
            }
            .nav-left-group {
                /* Garante que logo e o (agora oculto) menu fiquem juntos */
                /* MODIFICADO: Removemos o display flex do nav-left-group para que o menu flua para baixo */
                display: block; 
            }
            .logo {
                margin-right: 0;
            }

            .menu {
                /* TRANSFORMA O MENU EM HAMBÚRGUER */
                display: none; /* Esconde o menu por padrão */
                flex-direction: column;
                position: absolute;
                top: 50px; /* Abaixo da navbar */
                left: 0;
                width: 100%;
                background-color: #ffffff;
                box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
                border-top: 1px solid var(--cor-borda);
                padding: 10px 0;
            }

            .menu.menu-open {
                display: flex; /* Mostra o menu quando a classe é adicionada pelo JS */
            }
            
            .menu a {
                padding: 10px 5%; /* Ajusta o padding dos links do menu */
                border-bottom: none;
                font-size: 18px;
            }
            
            .menu-toggle {
                display: block; /* Mostra o botão Hambúrguer */
            }

            /* 2. Container Principal */
            .dashboard-container {
                padding: 0 5% 40px; /* Ajusta o padding para telas menores */
            }

            /* 3. Cartões de Resumo */
            .summary-grid {
                /* Transforma a grade de 3 colunas em 1 coluna */
                grid-template-columns: 1fr; 
            }
            
            /* 4. Layout Principal (Logs e Alertas) */
            .main-content-grid {
                /* Transforma a grade de 2 colunas em 1 coluna */
                grid-template-columns: 1fr;
            }
            
            /* Ajustes de tipografia no mobile */
            .summary-card h2 {
                font-size: 24px;
            }
            .summary-card p {
                font-size: 13px;
            }
            .activity-log-card h3, .alert-card h3 {
                font-size: 16px;
            }
        }
        
        /* Tablet (Telas entre 768px e 1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            .summary-grid {
                /* Em tablets, 2 colunas podem ser mais adequadas */
                grid-template-columns: repeat(2, 1fr); 
            }
            .main-content-grid {
                /* Mantém 2 colunas, mas a proporção pode mudar */
                grid-template-columns: 1fr 1fr;
            }
            .dashboard-container {
                padding: 0 20px 40px;
            }
        }
        
        /* Desktop (Telas maiores que 1024px) */
        @media (min-width: 1025px) {
            .summary-grid {
                /* Volta para 3 colunas no desktop */
                grid-template-columns: repeat(3, 1fr);
            }
            .main-content-grid {
                /* Volta para 2fr 1fr no desktop */
                grid-template-columns: 2fr 1fr;
            }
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
            border: 1px solid #f5eddf; 
        }
        
        /* --- 1. Grade de Resumo (Topo) --- */
        .summary-grid {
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
            border: 1px solid #f5eddf; 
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
        /* Cores específicas dos ícones */
        .summary-card:nth-child(1) .icon-box { background-color: rgba(163, 124, 95, 0.1); color: #a37c5f; } 
        .summary-card:nth-child(2) .icon-box { background-color: rgba(255, 165, 0, 0.1); color: orange; } 
        .summary-card:nth-child(3) .icon-box { background-color: rgba(255, 0, 0, 0.1); color: #ff6384; } 

        /* --- 2. Layout Principal (Log de Atividades e Alertas) --- */
        .main-content-grid {
            gap: 20px;
            margin-bottom: 25px;
        }
        
        /* --- ESTILOS LOG DE ATIVIDADES --- */
        .activity-log-card h3 {
            margin-top: 0;
            font-weight: 600;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .log-item {
            border-bottom: 1px solid #f0e9e1;
            padding: 10px 0;
            display: flex;
            flex-direction: column;
            font-size: 14px;
        }
        .log-item:last-child {
            border-bottom: none;
        }
        .log-item .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .log-item .action-type {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
            text-transform: uppercase; 
        }
        /* As classes devem corresponder aos valores da coluna 'acao' */
        .log-item .action-type.criado { background-color: var(--cor-criado); }
        .log-item .action-type.editado { background-color: var(--cor-editado); color: var(--cor-texto); }
        .log-item .action-type.excluido { background-color: var(--cor-excluido); }
        .log-item .action-type.entrada { background-color: #3b5998; }
        .log-item .action-type.saida { background-color: #FF6384; }

        .log-item .user-info {
            font-size: 13px;
            color: #777;
            margin-top: 3px;
        }
        .log-item .details-content {
            font-size: 13px;
            color: #555;
            margin-top: 5px;
            padding-left: 5px;
            border-left: 3px solid var(--cor-destaque);
        }
        /* --- FIM ESTILOS LOG DE ATIVIDADES --- */
        
        /* Estilos para Alertas de Estoque Baixo (Mantidos) */
        .alert-card h3 {
            margin-top: 0;
            display: flex;
            align-items: center;
            color: var(--cor-texto);
            font-weight: 500;
        }
        .alert-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background-color: #fff0f0; 
            border-radius: 6px;
            margin-bottom: 8px;
            border: 1px solid #ff638450;
        }
        .alert-item p {
            font-weight: 600;
            margin: 0;
            color: #cc0000;
        }
        .unit-count {
            background-color: #ff6384; 
            color: white; 
            padding: 4px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold;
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
        </div>
        
        <button class="menu-toggle" aria-label="Abrir Menu">
            <i class="fas fa-bars"></i>
        </button>

        <div class="menu" id="nav-menu">
            <a href="movimentacoes.php" class="active">Movimentação</a>
            <a href="produtos.php">Produtos</a>
            <a href="cadastro_produtos.php">Adicionar Produtos</a>
            <a href="logout.php">Sair</a>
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

    <div class="main-content-grid">
        
        <div class="card activity-log-card">
            <h3><i class="fas fa-history" style="color: var(--cor-destaque);"></i> Histórico de Movimentações</h3>
            
            <?php if (empty($logs)): ?>
                <p style="color: #888;">Nenhuma atividade de movimentação registrada.</p>
            <?php else: ?>
                <?php foreach ($logs as $log): 
                    // Formata a data e hora (data_hora é timestamp)
                    $data_formatada = (new DateTime($log['data_hora']))->format('d/m/Y H:i:s');
                    
                    // Converte a ação para classe CSS
                    $acao_class = strtolower($log['acao']);
                    
                    // Pega o nome do usuário, usando 'nome_usuario' do JOIN
                    $nome_usuario = htmlspecialchars($log['nome_usuario'] ?? 'Usuário Desconhecido');
                ?>
                    <div class="log-item">
                        <div class="header">
                            <span>**<?= htmlspecialchars($log['nome_produto'] ?? 'Produto Removido') ?>**</span>
                            <span class="action-type <?= $acao_class ?>"><?= htmlspecialchars($log['acao']) ?></span>
                        </div>
                        
                        <p class="user-info">
                            Por: **<?= $nome_usuario ?>**
                            em <?= $data_formatada ?>
                        </p>
                        
                        <p class="details-content">
                            <?= htmlspecialchars($log['detalhes'] ?? 'Sem detalhes.') ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card alert-card">
            <h3><i class="fas fa-exclamation-triangle" style="color: #ff6384; margin-right: 10px;"></i> Estoque Baixo</h3>
            
            <?php if (empty($alertas)): ?>
                <p style="color: #555;">Nenhum alerta de estoque baixo no momento.</p>
            <?php else: ?>
                <?php foreach ($alertas as $alerta): ?>
                    <div class="alert-item">
                        <p><?= htmlspecialchars($alerta['nome_produto']) ?></p>
                        <span class="unit-count">
                            <?= htmlspecialchars($alerta['quantidade']) ?> unit
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
    </div>
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navMenu = document.getElementById('nav-menu');

        menuToggle.addEventListener('click', function() {
            // Alterna a classe 'menu-open' no menu
            navMenu.classList.toggle('menu-open');
            
            // Opcional: Altera o ícone do hambúrguer para 'x' (times)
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
        
        // Fechar o menu ao clicar em um link (para uma melhor experiência do usuário)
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
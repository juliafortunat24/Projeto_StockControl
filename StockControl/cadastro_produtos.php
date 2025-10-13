<?php
session_start();
include 'conexao.php';

// Verifica se é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: inicio.php");
    exit;
}

// NOTE: Adicionei campos 'categoria' e 'status' ao POST, mas o seu SQL não os utiliza.
// Você precisaria adicionar as colunas `categoria` e `status` na sua tabela `produtos`
// e ajustar o INSERT INTO se quiser salvar esses dados.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    // O campo 'quantidade' foi renomeado para 'estoque' no formulário para coincidir com a imagem
    $quantidade = $_POST['estoque'];
    
    // TRATAMENTO DO PREÇO: Remove 'R$', espaços e substitui vírgula por ponto para salvar no BD
    $preco_formatado = str_replace(['R$', ' '], '', $_POST['preco']);
    $preco = str_replace(',', '.', $preco_formatado);

    $categoria = $_POST['categoria'] ?? null;
    $status = $_POST['status'] ?? 'Ativo';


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
    <title>Novo Produto</title>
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
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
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
            justify-content: flex-start; 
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
        /* Item ativo */
        .menu .active {
             font-weight: bold;
             color: var(--cor-texto); 
             border-bottom: 2px solid var(--cor-destaque); 
        }
        
        /* --- Restante do CSS do Formulário (IDÊNTICO) --- */
        .page-content {
            width: 90%;
            max-width: 600px;
        }

        .header-form {
            text-align: left; 
            margin-bottom: 30px;
        }

        .header-form h1 {
            font-size: 32px;
            margin-bottom: 5px;
            color: var(--cor-texto);
            font-weight: 600;
        }

        .header-form p {
            font-size: 14px;
            color: #777;
            margin-top: 0;
        }

        .form-card {
            background-color: var(--cor-card);
            padding: 30px;
            border-radius: var(--radius-card);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f5eddf; /* Borda suave */
        }

        .form-card h2 {
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--cor-texto);
            padding-bottom: 10px;
            border-bottom: 1px solid #e0d9cd;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            color: var(--cor-texto);
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-group input:not([type="file"]),
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--cor-borda-input);
            border-radius: var(--radius-input);
            box-sizing: border-box;
            background-color: white;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--cor-destaque);
            box-shadow: 0 0 0 2px rgba(163, 124, 95, 0.2);
            outline: none;
        }

        .inline-group {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .inline-group .input-wrapper {
            flex: 1;
        }
        
        .form-actions {
            margin-top: 35px;
            text-align: right;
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
            transition: background-color 0.2s;
        }

        .form-actions button:hover {
            background-color: var(--cor-destaque);
        }

        .mensagem {
            text-align: center;
            padding: 12px;
            background-color: #e0f7e0;
            border: 1px solid #a8dfa8;
            color: #38761d;
            margin-bottom: 20px;
            border-radius: var(--radius-input);
        }
        
        .file-upload-container {
            margin-top: 25px;
            border-top: 1px solid #e0d9cd;
            padding-top: 20px;
        }

        input[type="file"] {
            padding: 10px 0; 
            border: none;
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
                <a href="produtos.php">Produtos</a>
                <a href="cadastro_produtos.php" class="active">Adicionar Produtos</a>
                <a href="logout.php">Sair</a>

            </div>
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

            <div class="inline-group">
                
                <div class="input-wrapper">
                    <label>Preço (R$)</label>
                    <input type="text" name="preco" value="R$ 0,00" 
                           pattern="^R\$\s\d{1,3}(\.\d{3})*(,\d{2})?$"
                           required>
                </div>
                
                <div class="input-wrapper">
                    <label>Estoque Inicial</label>
                    <input type="number" name="estoque" value="0" min="0" required>
                </div>
            </div>

            <div class="inline-group">
                <div class="input-wrapper">
                    <label>Categoria</label>
                    <select name="categoria">
                        <option value="">Selecione uma categoria</option>
                        <option value="camisetas">Camisetas</option>
                        <option value="calcas">Calças</option>
                        <option value="vestidos">Vestidos</option>
                    </select>
                </div>
                
                <div class="input-wrapper">
                    <label>Status</label>
                    <select name="status">
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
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

</body>
</html>
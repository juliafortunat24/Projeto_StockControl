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
    // NOTE: Mantive a sua query original que NÃO insere Categoria e Status.
    // Para inserir Categoria e Status, o código seria:
    // $stmt = $pdo->prepare("INSERT INTO produtos (nome_produto, descricao, quantidade, preco, imagem, categoria, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    // if ($stmt->execute([$nome, $descricao, $quantidade, $preco, $nome_imagem, $categoria, $status])) { ... }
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
        /* CSS IDÊNTICO AO DA IMAGEM */
        :root {
            --cor-principal: #333;
            --cor-fundo: #f8f5f0; /* Bege claro da página */
            --cor-card: #f2ede4; /* Bege mais escuro do container */
            --cor-texto: #333;
            --cor-borda: #ccc;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--cor-fundo);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 20px 0;
            background-color: transparent;
            border-bottom: 1px solid #eee;
        }

        .navbar-content {
            width: 80%;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Logo (IW) */
        .logo img {
            height: 30px;
            vertical-align: middle;
        }

        .menu a {
            color: var(--cor-texto);
            text-decoration: none;
            margin-left: 40px;
            font-weight: 500;
        }

        .menu a:hover {
            text-decoration: underline;
        }
        
        /* Container Principal do Formulário */
        .page-content {
            width: 100%;
            max-width: 650px;
            margin-top: 40px;
        }

        .header-form {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-form h1 {
            font-size: 28px;
            margin-bottom: 5px;
            color: var(--cor-texto);
            font-weight: normal;
        }

        .header-form p {
            font-size: 14px;
            color: #777;
            margin-top: 0;
        }

        .form-card {
            background-color: var(--cor-card);
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0d9cd;
        }

        .form-card h2 {
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: bold;
            color: var(--cor-texto);
        }

        /* Estilização dos Inputs e Textarea */
        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--cor-borda);
            border-radius: 4px;
            box-sizing: border-box;
            background-color: white;
            font-size: 16px;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #aaa;
            font-style: italic;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Layout para Preço e Estoque (lado a lado) */
        .inline-group {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .inline-group .input-wrapper {
            flex: 1;
        }
        
        .inline-group label {
             font-size: 14px;
             color: var(--cor-texto);
             font-weight: bold;
             margin-bottom: 5px;
             display: block;
        }
        
        /* Ajuste do input de preço e estoque para ficarem lado a lado e ocuparem 100% da largura total */
        .inline-group input,
        .inline-group select {
             padding: 10px;
             width: 100%; /* Garante que o input preencha o wrapper */
        }
        
        /* O input de preço na imagem ocupa metade da largura, então vamos aplicar o estilo de flex aqui */
        .inline-group input {
            width: 100%;
        }

        /* REMOVEMOS: Estilo Específico para o input de preço com R$ (::before)
           ADICIONAMOS: Ajuste para o padding lateral do input para manter o valor centralizado */
        .input-preco-wrapper {
            position: relative;
        }
        
        /* Removido o ::before */

        .input-preco-wrapper input {
            /* Removido o padding-left */
            padding-left: 10px; 
            text-align: left; /* Garante que o texto 'R$ 0,00' comece à esquerda */
        }
        
        /* Botoes e Mensagens */
        .form-actions {
            margin-top: 30px;
            text-align: right;
        }

        .form-actions button {
            background-color: var(--cor-principal);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        .form-actions button:hover {
            background-color: #555;
        }

        .mensagem {
            text-align: center;
            padding: 10px;
            background-color: #e0f7e0;
            border: 1px solid #a8dfa8;
            color: #38761d;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        
        /* Estilizando o campo de arquivo (imagem) */
        .file-upload-container {
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-content">
        <div class="logo">
            <img src="uploads/logo_iw.png" alt="Logo IW"> 
        </div>
        <div class="menu">
            <a href="gerenciamento.php">Gerenciamento</a>
            <a href="produtos.php">Produtos</a>
            <a href="adicionar_produto.php">Adicionar Produtos</a>
        </div>
    </div>
</nav>

<div class="page-content">
    
    <div class="header-form">
        <h1>Novo Produto</h1>
        <p>Preencha os dados do produto</p>
    </div>
    
    <?php if(isset($mensagem)) echo "<p class='mensagem'>$mensagem</p>"; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <h2>Informações básicas</h2>

            <div class="form-group">
                <input type="text" name="nome" placeholder="Ex.: Camiseta básica branca" required>
            </div>
            
            <div class="form-group">
                <textarea name="descricao" placeholder="Descreva o produto..." required></textarea>
            </div>

            <div class="inline-group">
                
                <div class="input-wrapper">
                    <label>Preço (R$)*</label>
                    <div class="input-preco-wrapper">
                         <input type="text" name="preco" value="R$ 0,00" 
                            pattern="^R\$\s\d{1,3}(\.\d{3})*(,\d{2})?$"
                            required>
                    </div>
                </div>
                
                <div class="input-wrapper">
                    <label>Estoque</label>
                     <input type="number" name="estoque" value="0" required>
                </div>
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria">
                    <option value="">Selecione uma categoria</option>
                    <option value="camisetas">Camisetas</option>
                    <option value="calcas">Calças</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Ativo">Ativo</option>
                    <option value="Inativo">Inativo</option>
                </select>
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
<?php
session_start();
include 'conexao.php';

// Verifica se usuário é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: produtos.php");
    exit;
}

// Pega o ID do produto
$id_produto = $_GET['id'] ?? null;
if (!$id_produto) {
    header("Location: produtos.php");
    exit;
}

// Busca dados do produto
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id_produto = ?");
$stmt->execute([$id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo "Produto não encontrado!";
    exit;
}

// Processa envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_produto'];
    $descricao = $_POST['descricao'];
    $quantidade = $_POST['quantidade'];
    $preco = $_POST['preco'];
    $imagem = $produto['imagem']; // mantém a imagem antiga se não for trocada

    // Verifica se enviou uma nova imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novoNome = uniqid() . "." . $ext;
        $pasta = __DIR__ . "/uploads/";

        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        // Move a nova imagem
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . $novoNome)) {
            // Remove a imagem antiga
            if (!empty($imagem) && file_exists($pasta . $imagem)) {
                unlink($pasta . $imagem);
            }
            $imagem = $novoNome;
        }
    }


    // Pega os valores antigos (já buscados antes em $produto)
$alteracoes = [];

if ($produto['nome_produto'] !== $nome) {
    $alteracoes[] = "Nome: '{$produto['nome_produto']}' -> '$nome'";
}
if ($produto['descricao'] !== $descricao) {
    $alteracoes[] = "Descrição alterada";
}
if ($produto['quantidade'] != $quantidade) {
    $alteracoes[] = "Quantidade: {$produto['quantidade']} -> $quantidade";
}
if ($produto['preco'] != $preco) {
    $alteracoes[] = "Preço: {$produto['preco']} -> $preco";
}
if ($produto['imagem'] !== $imagem) {
    $alteracoes[] = "Imagem atualizada";
}

// Atualiza no banco
$stmt = $pdo->prepare("UPDATE produtos SET nome_produto = ?, descricao = ?, quantidade = ?, preco = ?, imagem = ? WHERE id_produto = ?");
$stmt->execute([$nome, $descricao, $quantidade, $preco, $imagem, $id_produto]);

// Registra movimentações (uma linha para cada alteração)
if (!empty($alteracoes)) {
    foreach ($alteracoes as $detalhe) {
        $stmtLog = $pdo->prepare("INSERT INTO movimentacoes (id_produto, acao, usuario_id, detalhes, data_hora) 
                                     VALUES (?, 'Editado', ?, ?, NOW())");
        $stmtLog->execute([$id_produto, $_SESSION['usuario_id'], $detalhe]);
    }
}


    header("Location: produtos.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Editar Produto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Variáveis de cor (Idênticas ao código anterior) */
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
            display: flex;
            justify-content: center; 
            align-items: flex-start; 
            min-height: 100vh;
            padding-top: 50px;
        }

        /* Container principal - Card de Edição */
        .edit-container {
            width: 100%;
            max-width: 600px;
            background-color: var(--cor-card);
            border-radius: var(--radius-card);
            padding: 30px; /* Padding padrão */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f5eddf;
            
            /* ADICIONADO: Espaçamento lateral para não grudar nas bordas no mobile */
            margin: 0 15px 50px 15px; 
        }
        
        /* Ajuste para telas grandes: centraliza o topo */
        @media (min-width: 630px) {
             .edit-container {
                margin: 0 auto 50px auto; 
             }
        }


        h2 {
            font-size: 24px;
            color: var(--cor-destaque);
            border-bottom: 2px solid #f0e9e1;
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 25px;
        }

        /* Estilos de Formulário - Não precisam de ajuste, pois usam width: 100% e box-sizing: border-box */
        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        form input[type="text"],
        form input[type="number"],
        form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid var(--cor-borda-input);
            border-radius: var(--radius-input);
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form textarea:focus {
            border-color: var(--cor-destaque);
            outline: none;
        }

        form textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        /* Estilo da Imagem Atual */
        .current-image-group {
            margin-bottom: 20px; 
        }

        .current-image-group img {
            display: block;
            margin-top: 10px;
            border-radius: var(--radius-input);
            border: 1px solid var(--cor-borda);
            /* Tamanho da imagem */
            width: 150px; 
            height: auto;
        }

        /* Espaço após o campo de arquivo */
        form input[type="file"] {
            margin-bottom: 20px; 
        }
        
        /* Estilo do Botão */
        button[type="submit"] {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: var(--cor-destaque);
            color: white;
            border: none;
            border-radius: var(--radius-input);
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px; 
        }

        button[type="submit"]:hover {
            background-color: #7e5f4a; /* Tom ligeiramente mais escuro */
        }
        
        /* MEDIA QUERY para Celulares (Telas menores que 500px) */
        @media (max-width: 500px) {
            
            body {
                padding-top: 20px; /* Reduz o padding superior no mobile */
                align-items: center;
            }
            
            .edit-container {
                /* Aumenta o padding horizontal no mobile para dar mais respiro */
                padding: 20px 15px; 
                /* Garante que o contêiner ocupe a maior parte da tela */
                width: 95%; 
                margin: 0 auto 30px auto; 
            }

            h2 {
                font-size: 20px; /* Reduz o tamanho do título */
                text-align: center; /* Centraliza o título */
                margin-bottom: 15px;
            }
            
            /* Ajusta a imagem no mobile */
            .current-image-group img {
                width: 100px; /* Reduz a imagem de visualização */
            }
            
            form label {
                font-size: 13px; /* Reduz o tamanho da fonte dos rótulos */
            }
        }
    </style>
</head>
<body>

<div class="edit-container">
    <h2><i class="fas fa-edit"></i> Editar Produto: <?= htmlspecialchars($produto['nome_produto']) ?></h2>

    <form method="POST" enctype="multipart/form-data">
        <label for="nome_produto">Nome:</label>
        <input type="text" id="nome_produto" name="nome_produto" value="<?= htmlspecialchars($produto['nome_produto']) ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" required><?= htmlspecialchars($produto['descricao']) ?></textarea>

        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade" value="<?= $produto['quantidade'] ?>" required>

        <label for="preco">Preço:</label>
        <input type="text" id="preco" name="preco" value="<?= $produto['preco'] ?>" required>

        <label for="imagem">Imagem (opcional, para substituir):</label>
        <input type="file" id="imagem" name="imagem"> 
        
        <?php if (!empty($produto['imagem']) && file_exists(__DIR__ . "/uploads/" . $produto['imagem'])): ?>
            <div class="current-image-group">
                <img src="uploads/<?= $produto['imagem'] ?>" alt="Imagem atual do produto">
            </div>
        <?php endif; ?>

        <button type="submit"><i class="fas fa-save"></i> Salvar Alterações</button>
    </form>
</div>

</body>
</html>
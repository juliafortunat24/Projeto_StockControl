<?php
session_start();
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #333;
            padding: 10px 20px;
            color: white;
        }
        .navbar .logo {
            display: flex;
            align-items: center;
        }
        .navbar .logo img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar .menu a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-left: 15px;
        }
        .navbar .menu a:hover {
            text-decoration: underline;
        }
        /* Produtos */
        .produto {
            border: 1px solid #000;
            padding: 10px;
            margin: 15px;
            border-radius: 8px;
            max-width: 400px;
        }
        .produto img {
            border-radius: 4px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">
        <img src="uploads/logo.png" alt="Logo"> <!-- coloque sua logo em uploads/logo.png -->
        <span>Minha Loja</span>
    </div>
    <div class="menu">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="movimentacoes.php">Movimentações</a>
            <a href="logout.php">Sair</a>
        <?php endif; ?>
    </div>
</div>

<h2 style="margin:20px;">Produtos</h2>

<?php
// Botão apenas para admin
if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'admin') {
    echo '<p style="margin:20px;"><a href="cadastro_produtos.php">Cadastrar Novo Produto</a></p>';
}

// Busca produtos
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id_produto DESC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($produtos as $produto) {
    echo "<div class='produto'>";

    // Caminho absoluto para a pasta uploads
    $caminhoImagem = __DIR__ . "/uploads/" . $produto['imagem'];
    $urlImagem = "uploads/" . $produto['imagem'];

    if (!empty($produto['imagem']) && file_exists($caminhoImagem)) {
        echo "<img src='{$urlImagem}' width='150'><br>";
    } else {
        echo "<img src='uploads/placeholder.png' width='150'><br>";
    }

    echo "<strong>Nome:</strong> {$produto['nome_produto']}<br>";
    echo "<strong>Descrição:</strong> {$produto['descricao']}<br>";
    echo "<strong>Quantidade:</strong> {$produto['quantidade']}<br>";
    echo "<strong>Preço:</strong> R$ {$produto['preco']}<br>";

    // Buscar comentários do produto
    $stmt2 = $pdo->prepare("SELECT c.comentario, u.nome_usuario, c.data_hora 
                            FROM comentarios c 
                            JOIN usuarios u ON c.id_usuario = u.id_usuario 
                            WHERE c.id_produto = ? 
                            ORDER BY c.data_hora DESC");
    $stmt2->execute([$produto['id_produto']]);
    $comentarios = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    echo "<strong>Comentários:</strong><br>";
    foreach($comentarios as $com) {
        echo "<p><em>{$com['nome_usuario']} ({$com['data_hora']}):</em> {$com['comentario']}</p>";
    }

        // Dentro do foreach dos produtos
if (isset($_SESSION['usuario_id'])) {
    echo "<p><a href='comentarios.php?id={$produto['id_produto']}'>Comentar</a></p>";
}

    echo "</div>";
}
?>

</body>
</html>

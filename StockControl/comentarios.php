<?php
session_start();
include 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Produto selecionado (via GET)
$id_produto = $_GET['id'] ?? null;

// Busca todos os produtos para o filtro
$stmt = $pdo->query("SELECT id_produto, nome_produto FROM produtos ORDER BY nome_produto ASC");
$lista_produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Se nenhum produto foi selecionado, pega o primeiro da lista
if (!$id_produto && !empty($lista_produtos)) {
    $id_produto = $lista_produtos[0]['id_produto'];
}

// Busca informações do produto
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id_produto = ?");
$stmt->execute([$id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo "Produto não encontrado!";
    exit;
}

// Se enviou comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario'])) {
    $comentario = $_POST['comentario'];
    $id_usuario = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO comentarios (id_produto, id_usuario, comentario, data_hora) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$id_produto, $id_usuario, $comentario]);

    header("Location: comentarios.php?id=" . $id_produto);
    exit;
}

// Busca comentários do produto selecionado
$stmt2 = $pdo->prepare("SELECT c.comentario, u.nome_usuario, c.data_hora 
                        FROM comentarios c 
                        JOIN usuarios u ON c.id_usuario = u.id_usuario 
                        WHERE c.id_produto = ? 
                        ORDER BY c.data_hora DESC");
$stmt2->execute([$id_produto]);
$comentarios = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comentários - <?= htmlspecialchars($produto['nome_produto']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .navbar {
            display: flex; align-items: center; justify-content: space-between;
            background-color: #333; padding: 10px 20px; color: white;
        }
        .navbar .logo { display: flex; align-items: center; }
        .navbar .logo img { height: 40px; margin-right: 10px; }
        .navbar .menu a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
        .navbar .menu a:hover { text-decoration: underline; }
        .container { padding: 20px; }
        .comentario { border-bottom: 1px solid #ddd; padding: 10px 0; }
        .filtro { margin-bottom: 20px; }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">
        <img src="uploads/logo.png" alt="Logo">
        <span>Minha Loja</span>
    </div>
    <div class="menu">
        <a href="produtos.php">Voltar</a>
        <a href="logout.php">Sair</a>
    </div>
</div>

<div class="container">
    <h2>Comentários sobre <?= htmlspecialchars($produto['nome_produto']) ?></h2>

    <!-- Filtro de produto -->
    <div class="filtro">
        <form method="GET" action="comentarios.php">
            <label for="id">Escolha um produto:</label>
            <select name="id" id="id" onchange="this.form.submit()">
                <?php foreach ($lista_produtos as $p): ?>
                    <option value="<?= $p['id_produto'] ?>" <?= $p['id_produto'] == $id_produto ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nome_produto']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- Lista de comentários -->
    <?php if (!empty($comentarios)): ?>
        <?php foreach($comentarios as $com): ?>
            <div class="comentario">
                <p><strong><?= htmlspecialchars($com['nome_usuario']) ?></strong> (<?= $com['data_hora'] ?>):</p>
                <p><?= htmlspecialchars($com['comentario']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Nenhum comentário ainda para este produto.</p>
    <?php endif; ?>

    <!-- Formulário para novo comentário -->
    <h3>Adicionar comentário</h3>
    <form method="POST">
        <textarea name="comentario" placeholder="Escreva seu comentário..." required></textarea><br><br>
        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>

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
    <title>Editar Produto</title>
</head>
<body>
<h2>Editar Produto</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Nome:</label><br>
    <input type="text" name="nome_produto" value="<?= htmlspecialchars($produto['nome_produto']) ?>" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" required><?= htmlspecialchars($produto['descricao']) ?></textarea><br><br>

    <label>Quantidade:</label><br>
    <input type="number" name="quantidade" value="<?= $produto['quantidade'] ?>" required><br><br>

    <label>Preço:</label><br>
    <input type="text" name="preco" value="<?= $produto['preco'] ?>" required><br><br>

    <label>Imagem (opcional, para substituir):</label><br>
    <input type="file" name="imagem"><br>
    <?php if (!empty($produto['imagem']) && file_exists(__DIR__ . "/uploads/" . $produto['imagem'])): ?>
        <img src="uploads/<?= $produto['imagem'] ?>" width="150"><br>
    <?php endif; ?><br>

    <button type="submit">Salvar Alterações</button>
</form>
</body>
</html>

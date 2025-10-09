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

// Busca a imagem para excluir do servidor
$stmt = $pdo->prepare("SELECT imagem FROM produtos WHERE id_produto = ?");
$stmt->execute([$id_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($produto) {
    // Remove a imagem do servidor
    $caminhoImagem = __DIR__ . "/uploads/" . $produto['imagem'];
    if (!empty($produto['imagem']) && file_exists($caminhoImagem)) {
        unlink($caminhoImagem);
    }

    // Remove produto do banco
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id_produto = ?");
    $stmt->execute([$id_produto]);
}



// Redireciona de volta
header("Location: produtos.php");
exit;
?>

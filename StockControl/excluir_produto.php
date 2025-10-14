<?php
session_start();
include 'conexao.php';

// Verifica se usuário é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: produtos.php");
    exit;
}

// ... seu código de verificação de sessão e conexão ...

// Pega o ID do produto
$id_produto = $_GET['id'] ?? null;
if (!$id_produto) {
    header("Location: produtos.php");
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Excluir comentários relacionados (se houver a tabela 'comentarios')
    $stmt_comentarios = $pdo->prepare("DELETE FROM comentarios WHERE id_produto = ?");
    $stmt_comentarios->execute([$id_produto]);
    
    // 2. Excluir movimentações relacionadas
    $stmt_movimentacoes = $pdo->prepare("DELETE FROM movimentacoes WHERE id_produto = ?");
    $stmt_movimentacoes->execute([$id_produto]);

    // 3. Excluir o produto (agora seguro)
    $stmt_produto = $pdo->prepare("DELETE FROM produtos WHERE id_produto = ?");
    $stmt_produto->execute([$id_produto]);

    $pdo->commit();
    
    // Redireciona com sucesso
    header("Location: produtos.php?status=excluido");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    // Exibe ou loga o erro de exclusão
    die("Erro ao excluir o produto e suas dependências: " . $e->getMessage());
}

// Redireciona de volta
header("Location: produtos.php");
exit;
?>

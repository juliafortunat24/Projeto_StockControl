<?php
session_start();
include 'conexao.php';

// Verifica se está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Busca movimentações (juntando produto e usuário que fez a ação)
$stmt = $pdo->query("
    SELECT m.*, p.nome_produto, u.nome_usuario 
    FROM movimentacoes m
    JOIN produtos p ON m.id_produto = p.id_produto
    JOIN usuarios u ON m.usuario_id = u.id_usuario
    ORDER BY m.data_hora DESC
    LIMIT 50
");
$movs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Movimentações</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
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
            margin-left: 15px;
            font-weight: bold;
        }
        .navbar .menu a:hover {
            text-decoration: underline;
        }
        h2 {
            margin: 20px;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #aaa;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        tr:nth-child(even){
            background: #f9f9f9;
        }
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
        <a href="produtos.php">Produtos</a>
        <a href="logout.php">Sair</a>
    </div>
</div>

<h2>Histórico de Movimentações</h2>

<table>
    <tr>
        <th>Produto</th>
        <th>Ação</th>
        <th>Usuário</th>
        <th>Detalhes</th>
        <th>Data/Hora</th>
    </tr>
    <?php foreach ($movs as $mov): ?>
    <tr>
        <td><?= htmlspecialchars($mov['nome_produto']) ?></td>
        <td><?= htmlspecialchars($mov['acao']) ?></td>
        <td><?= htmlspecialchars($mov['nome_usuario']) ?></td>
        <td><?= htmlspecialchars($mov['detalhes']) ?></td>
        <td><?= htmlspecialchars($mov['data_hora']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>


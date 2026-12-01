<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Editora do Conhecimento</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<header class="topo topo-admin">
    <div class="container topo-conteudo">
        <a href="index.php" class="logo">Painel <span>Admin</span></a>
        <nav>
            <a href="index.php">Produtos</a>
            <a href="produto_form.php">Novo produto</a>
            <a href="categorias.php">Categorias</a>
            <a href="pedidos.php">Pedidos</a>
            <a href="../index.php">Ver loja</a>
            <a href="logout.php">Sair (<?= e($_SESSION["admin_usuario"]) ?>)</a>
        </nav>
    </div>
</header>

<main class="container">

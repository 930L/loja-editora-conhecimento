<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editora do Conhecimento - Loja</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<header class="topo">
    <div class="container topo-conteudo">
        <a href="index.php" class="logo">Editora do <span>Conhecimento</span></a>
        <nav>
            <a href="index.php">Livros</a>
            <a href="carrinho.php">Carrinho (<?= total_itens_carrinho() ?>)</a>
            <a href="admin/login.php">Admin</a>
        </nav>
    </div>
</header>

<main class="container">

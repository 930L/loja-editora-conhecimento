<?php
require "config/conexao.php";

// Filtros vindos da URL: ?busca=...&categoria=...
$busca     = trim($_GET["busca"] ?? "");
$categoria = (int) ($_GET["categoria"] ?? 0);

// Monta a consulta conforme os filtros
$sql    = "SELECT * FROM produtos WHERE titulo LIKE ?";
$termo  = "%" . $busca . "%";

if ($categoria > 0) {
    $sql .= " AND categoria_id = ? ORDER BY titulo";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "si", $termo, $categoria);
} else {
    $sql .= " ORDER BY titulo";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "s", $termo);
}

mysqli_stmt_execute($stmt);
$produtos = mysqli_stmt_get_result($stmt);

$categorias = mysqli_query($conexao, "SELECT * FROM categorias ORDER BY nome");

include "includes/cabecalho.php";
?>

<section class="banner">
    <h1>Literatura espiritualista e universalista</h1>
    <p>Obras para o estudo, o autoconhecimento e a expansão da consciência.</p>
</section>

<form class="filtros" method="get" action="index.php">
    <input type="text" name="busca" placeholder="Buscar livro..." value="<?= e($busca) ?>">
    <select name="categoria">
        <option value="0">Todas as categorias</option>
        <?php while ($cat = mysqli_fetch_assoc($categorias)): ?>
            <option value="<?= $cat["id"] ?>" <?= $categoria == $cat["id"] ? "selected" : "" ?>>
                <?= e($cat["nome"]) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="botao">Filtrar</button>
</form>

<div class="grade-produtos">
    <?php if (mysqli_num_rows($produtos) === 0): ?>
        <p class="aviso">Nenhum livro encontrado.</p>
    <?php endif; ?>

    <?php while ($p = mysqli_fetch_assoc($produtos)): ?>
        <div class="card">
            <a href="produto.php?id=<?= $p["id"] ?>">
                <?php if ($p["imagem"]): ?>
                    <img src="uploads/<?= e($p["imagem"]) ?>" alt="<?= e($p["titulo"]) ?>">
                <?php else: ?>
                    <div class="sem-imagem">Sem imagem</div>
                <?php endif; ?>
            </a>
            <h3><?= e($p["titulo"]) ?></h3>
            <p class="preco"><?= formatar_preco($p["preco"]) ?></p>

            <?php if ($p["estoque"] > 0): ?>
                <a class="botao" href="carrinho.php?acao=adicionar&id=<?= $p["id"] ?>">Adicionar ao carrinho</a>
            <?php else: ?>
                <span class="esgotado">Esgotado</span>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<?php include "includes/rodape.php"; ?>

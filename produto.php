<?php
require "config/conexao.php";

$id = (int) ($_GET["id"] ?? 0);

$stmt = mysqli_prepare($conexao,
    "SELECT p.*, c.nome AS categoria
     FROM produtos p
     LEFT JOIN categorias c ON c.id = p.categoria_id
     WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

include "includes/cabecalho.php";

if (!$produto) {
    echo "<p class='aviso'>Livro não encontrado.</p>";
    include "includes/rodape.php";
    exit;
}
?>

<div class="detalhe">
    <div>
        <?php if ($produto["imagem"]): ?>
            <img src="uploads/<?= e($produto["imagem"]) ?>" alt="<?= e($produto["titulo"]) ?>">
        <?php else: ?>
            <div class="sem-imagem grande">Sem imagem</div>
        <?php endif; ?>
    </div>

    <div>
        <h1><?= e($produto["titulo"]) ?></h1>
        <?php if ($produto["autor"]): ?>
            <p><strong>Autor:</strong> <?= e($produto["autor"]) ?></p>
        <?php endif; ?>
        <?php if ($produto["categoria"]): ?>
            <p><strong>Categoria:</strong> <?= e($produto["categoria"]) ?></p>
        <?php endif; ?>

        <p class="preco grande"><?= formatar_preco($produto["preco"]) ?></p>
        <p><?= nl2br(e($produto["descricao"])) ?></p>

        <?php if ($produto["estoque"] > 0): ?>
            <p class="estoque"><?= $produto["estoque"] ?> unidade(s) em estoque</p>
            <a class="botao" href="carrinho.php?acao=adicionar&id=<?= $produto["id"] ?>">Adicionar ao carrinho</a>
        <?php else: ?>
            <span class="esgotado">Esgotado</span>
        <?php endif; ?>

        <p><a href="index.php">&larr; Voltar para a loja</a></p>
    </div>
</div>

<?php include "includes/rodape.php"; ?>

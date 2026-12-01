<?php
require "verifica.php";

$produtos = mysqli_query($conexao,
    "SELECT p.*, c.nome AS categoria
     FROM produtos p
     LEFT JOIN categorias c ON c.id = p.categoria_id
     ORDER BY p.titulo");

// Mensagens de retorno (?msg=salvo, ?msg=excluido)
$mensagens = [
    "salvo"    => "Produto salvo com sucesso.",
    "excluido" => "Produto excluído.",
];
$msg = $mensagens[$_GET["msg"] ?? ""] ?? "";

include "topo.php";
?>

<div class="titulo-pagina">
    <h1>Produtos</h1>
    <a href="produto_form.php" class="botao">+ Novo produto</a>
</div>

<?php if ($msg): ?>
    <p class="mensagem ok"><?= e($msg) ?></p>
<?php endif; ?>

<table class="tabela">
    <tr>
        <th>ID</th>
        <th>Imagem</th>
        <th>Título</th>
        <th>Categoria</th>
        <th>Preço</th>
        <th>Estoque</th>
        <th>Ações</th>
    </tr>
    <?php while ($p = mysqli_fetch_assoc($produtos)): ?>
        <tr>
            <td><?= $p["id"] ?></td>
            <td>
                <?php if ($p["imagem"]): ?>
                    <img src="../uploads/<?= e($p["imagem"]) ?>" class="miniatura" alt="">
                <?php else: ?>
                    &mdash;
                <?php endif; ?>
            </td>
            <td><?= e($p["titulo"]) ?></td>
            <td><?= e($p["categoria"] ?? "—") ?></td>
            <td><?= formatar_preco($p["preco"]) ?></td>
            <td class="<?= $p["estoque"] == 0 ? "texto-perigo" : "" ?>"><?= $p["estoque"] ?></td>
            <td>
                <div class="acoes-tabela">
                    <a href="produto_form.php?id=<?= $p["id"] ?>" class="botao pequeno">Editar</a>
                    <form method="post" action="produto_excluir.php">
                        <input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <button type="submit" class="botao pequeno perigo">Excluir</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include "rodape.php"; ?>

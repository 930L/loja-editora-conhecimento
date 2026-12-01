<?php
require "config/conexao.php";

// O carrinho fica na sessão no formato: [id_do_produto => quantidade]
if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}

$acao = $_GET["acao"] ?? "";
$id   = (int) ($_GET["id"] ?? 0);

// Adicionar 1 unidade
if ($acao === "adicionar" && $id > 0) {
    $_SESSION["carrinho"][$id] = ($_SESSION["carrinho"][$id] ?? 0) + 1;
    header("Location: carrinho.php");
    exit;
}

// Remover o produto do carrinho
if ($acao === "remover" && $id > 0) {
    unset($_SESSION["carrinho"][$id]);
    header("Location: carrinho.php");
    exit;
}

// Atualizar as quantidades (formulário)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["qtd"])) {
    foreach ($_POST["qtd"] as $idProduto => $qtd) {
        $qtd = (int) $qtd;
        if ($qtd <= 0) {
            unset($_SESSION["carrinho"][(int) $idProduto]);
        } else {
            $_SESSION["carrinho"][(int) $idProduto] = $qtd;
        }
    }
    header("Location: carrinho.php");
    exit;
}

// Busca no banco os produtos que estão no carrinho
$itens = [];
$total = 0;

foreach ($_SESSION["carrinho"] as $idProduto => $qtd) {
    $stmt = mysqli_prepare($conexao, "SELECT id, titulo, preco, estoque FROM produtos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $idProduto);
    mysqli_stmt_execute($stmt);
    $produto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$produto) {                       // produto foi excluído
        unset($_SESSION["carrinho"][$idProduto]);
        continue;
    }

    // Não deixa passar do estoque disponível
    if ($qtd > $produto["estoque"]) {
        $qtd = $produto["estoque"];
        $_SESSION["carrinho"][$idProduto] = $qtd;
    }
    if ($qtd <= 0) {
        unset($_SESSION["carrinho"][$idProduto]);
        continue;
    }

    $produto["quantidade"] = $qtd;
    $produto["subtotal"]   = $qtd * $produto["preco"];
    $total += $produto["subtotal"];
    $itens[] = $produto;
}

include "includes/cabecalho.php";
?>

<h1>Meu carrinho</h1>

<?php if (empty($itens)): ?>
    <p class="aviso">Seu carrinho está vazio. <a href="index.php">Ver livros</a></p>
<?php else: ?>
    <form method="post" action="carrinho.php">
        <table class="tabela">
            <tr>
                <th>Livro</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($itens as $item): ?>
                <tr>
                    <td><?= e($item["titulo"]) ?></td>
                    <td><?= formatar_preco($item["preco"]) ?></td>
                    <td>
                        <input type="number" name="qtd[<?= $item["id"] ?>]"
                               value="<?= $item["quantidade"] ?>" min="0" max="<?= $item["estoque"] ?>" class="qtd">
                    </td>
                    <td><?= formatar_preco($item["subtotal"]) ?></td>
                    <td><a class="link-perigo" href="carrinho.php?acao=remover&id=<?= $item["id"] ?>">Remover</a></td>
                </tr>
            <?php endforeach; ?>
            <tr class="linha-total">
                <td colspan="3">Total</td>
                <td colspan="2"><?= formatar_preco($total) ?></td>
            </tr>
        </table>

        <div class="acoes">
            <button type="submit" class="botao secundario">Atualizar quantidades</button>
            <a href="finalizar.php" class="botao">Finalizar compra</a>
        </div>
    </form>
<?php endif; ?>

<?php include "includes/rodape.php"; ?>

<?php
require "config/conexao.php";

$carrinho = $_SESSION["carrinho"] ?? [];
$erro     = "";
$pedidoId = 0;

if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente  = trim($_POST["cliente"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");

    if ($cliente === "" || $email === "" || $endereco === "") {
        $erro = "Preencha nome, e-mail e endereço.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "E-mail inválido.";
    } else {
        // Busca os produtos de novo no banco (o preço vem do banco, não do navegador)
        $itens = [];
        $total = 0;
        foreach ($carrinho as $idProduto => $qtd) {
            $stmt = mysqli_prepare($conexao, "SELECT id, titulo, preco, estoque FROM produtos WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $idProduto);
            mysqli_stmt_execute($stmt);
            $p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if (!$p || $p["estoque"] < $qtd) {
                $erro = "Estoque insuficiente para um dos livros. Revise o carrinho.";
                break;
            }
            $p["quantidade"] = $qtd;
            $total += $qtd * $p["preco"];
            $itens[] = $p;
        }

        if ($erro === "") {
            // 1) Grava o pedido
            $stmt = mysqli_prepare($conexao,
                "INSERT INTO pedidos (cliente, email, telefone, endereco, total) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssd", $cliente, $email, $telefone, $endereco, $total);
            mysqli_stmt_execute($stmt);
            $pedidoId = mysqli_insert_id($conexao);

            // 2) Grava os itens e dá baixa no estoque
            foreach ($itens as $item) {
                $stmt = mysqli_prepare($conexao,
                    "INSERT INTO itens_pedido (pedido_id, produto_id, titulo, quantidade, preco_unitario)
                     VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iisid",
                    $pedidoId, $item["id"], $item["titulo"], $item["quantidade"], $item["preco"]);
                mysqli_stmt_execute($stmt);

                $stmt = mysqli_prepare($conexao, "UPDATE produtos SET estoque = estoque - ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ii", $item["quantidade"], $item["id"]);
                mysqli_stmt_execute($stmt);
            }

            // 3) Esvazia o carrinho
            $_SESSION["carrinho"] = [];
        }
    }
}

include "includes/cabecalho.php";
?>

<?php if ($pedidoId > 0): ?>
    <div class="caixa sucesso">
        <h1>Pedido realizado!</h1>
        <p>Obrigado, <?= e($cliente) ?>. Seu pedido nº <strong><?= $pedidoId ?></strong>
           no valor de <strong><?= formatar_preco($total) ?></strong> foi registrado.</p>
        <p>Entraremos em contato pelo e-mail <?= e($email) ?>.</p>
        <a href="index.php" class="botao">Voltar à loja</a>
    </div>
<?php else: ?>
    <h1>Finalizar compra</h1>

    <?php if ($erro): ?>
        <p class="mensagem erro"><?= e($erro) ?></p>
    <?php endif; ?>

    <form method="post" class="formulario">
        <label>Nome completo *
            <input type="text" name="cliente" value="<?= e($_POST["cliente"] ?? "") ?>" required>
        </label>
        <label>E-mail *
            <input type="email" name="email" value="<?= e($_POST["email"] ?? "") ?>" required>
        </label>
        <label>Telefone
            <input type="text" name="telefone" value="<?= e($_POST["telefone"] ?? "") ?>">
        </label>
        <label>Endereço de entrega *
            <textarea name="endereco" rows="3" required><?= e($_POST["endereco"] ?? "") ?></textarea>
        </label>
        <button type="submit" class="botao">Confirmar pedido</button>
        <a href="carrinho.php">&larr; Voltar ao carrinho</a>
    </form>
<?php endif; ?>

<?php include "includes/rodape.php"; ?>

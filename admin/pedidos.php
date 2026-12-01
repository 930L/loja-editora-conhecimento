<?php
require "verifica.php";

$statusValidos = ["Pendente", "Pago", "Enviado", "Entregue", "Cancelado"];

// Alterar o status de um pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = (int) ($_POST["id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if (in_array($status, $statusValidos)) {
        $stmt = mysqli_prepare($conexao, "UPDATE pedidos SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: pedidos.php");
    exit;
}

$pedidos = mysqli_query($conexao, "SELECT * FROM pedidos ORDER BY criado_em DESC");

include "topo.php";
?>

<h1>Pedidos</h1>

<?php if (mysqli_num_rows($pedidos) === 0): ?>
    <p class="aviso">Nenhum pedido recebido ainda.</p>
<?php endif; ?>

<?php while ($pedido = mysqli_fetch_assoc($pedidos)): ?>
    <?php
    // Itens deste pedido
    $stmt = mysqli_prepare($conexao, "SELECT * FROM itens_pedido WHERE pedido_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $pedido["id"]);
    mysqli_stmt_execute($stmt);
    $itens = mysqli_stmt_get_result($stmt);
    ?>
    <div class="caixa pedido">
        <div class="pedido-topo">
            <h3>Pedido nº <?= $pedido["id"] ?></h3>
            <span><?= date("d/m/Y H:i", strtotime($pedido["criado_em"])) ?></span>
        </div>

        <p>
            <strong><?= e($pedido["cliente"]) ?></strong> &middot; <?= e($pedido["email"]) ?>
            <?= $pedido["telefone"] ? "&middot; " . e($pedido["telefone"]) : "" ?><br>
            <?= e($pedido["endereco"]) ?>
        </p>

        <ul>
            <?php while ($item = mysqli_fetch_assoc($itens)): ?>
                <li><?= $item["quantidade"] ?>x <?= e($item["titulo"]) ?>
                    &mdash; <?= formatar_preco($item["preco_unitario"]) ?></li>
            <?php endwhile; ?>
        </ul>

        <div class="pedido-rodape">
            <strong>Total: <?= formatar_preco($pedido["total"]) ?></strong>

            <form method="post" class="form-status">
                <input type="hidden" name="id" value="<?= $pedido["id"] ?>">
                <select name="status">
                    <?php foreach ($statusValidos as $s): ?>
                        <option <?= $pedido["status"] === $s ? "selected" : "" ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="botao pequeno">Atualizar</button>
            </form>
        </div>
    </div>
<?php endwhile; ?>

<?php include "rodape.php"; ?>

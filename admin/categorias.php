<?php
require "verifica.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Adicionar categoria
    if (isset($_POST["nome"])) {
        $nome = trim($_POST["nome"]);
        if ($nome === "") {
            $erro = "Informe o nome da categoria.";
        } else {
            $stmt = mysqli_prepare($conexao, "INSERT INTO categorias (nome) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $nome);
            mysqli_stmt_execute($stmt);
            header("Location: categorias.php");
            exit;
        }
    }

    // Excluir categoria (os produtos ficam "sem categoria")
    if (isset($_POST["excluir_id"])) {
        $id = (int) $_POST["excluir_id"];
        $stmt = mysqli_prepare($conexao, "DELETE FROM categorias WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: categorias.php");
        exit;
    }
}

$categorias = mysqli_query($conexao,
    "SELECT c.id, c.nome, COUNT(p.id) AS total
     FROM categorias c
     LEFT JOIN produtos p ON p.categoria_id = c.id
     GROUP BY c.id, c.nome
     ORDER BY c.nome");

include "topo.php";
?>

<h1>Categorias</h1>

<?php if ($erro): ?>
    <p class="mensagem erro"><?= e($erro) ?></p>
<?php endif; ?>

<form method="post" class="filtros">
    <input type="text" name="nome" placeholder="Nova categoria" required>
    <button type="submit" class="botao">+ Adicionar</button>
</form>

<table class="tabela">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Produtos</th>
        <th>Ações</th>
    </tr>
    <?php while ($c = mysqli_fetch_assoc($categorias)): ?>
        <tr>
            <td><?= $c["id"] ?></td>
            <td><?= e($c["nome"]) ?></td>
            <td><?= $c["total"] ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="excluir_id" value="<?= $c["id"] ?>">
                    <button type="submit" class="botao pequeno perigo">Excluir</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include "rodape.php"; ?>

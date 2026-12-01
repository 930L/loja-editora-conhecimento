<?php
require "verifica.php";

// Só aceita exclusão via POST (botão do formulário)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

// Busca a imagem para apagar o arquivo também
$stmt = mysqli_prepare($conexao, "SELECT imagem FROM produtos WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$produto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($produto) {
    if ($produto["imagem"] && file_exists("../uploads/" . $produto["imagem"])) {
        unlink("../uploads/" . $produto["imagem"]);
    }

    $stmt = mysqli_prepare($conexao, "DELETE FROM produtos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?msg=excluido");
exit;

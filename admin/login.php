<?php
require "../config/conexao.php";

// Se já está logado, vai direto para o painel
if (isset($_SESSION["admin_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $senha   = $_POST["senha"] ?? "";

    $stmt = mysqli_prepare($conexao, "SELECT id, usuario, senha FROM administradores WHERE usuario = ?");
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // password_verify compara a senha digitada com a senha criptografada do banco
    if ($admin && password_verify($senha, $admin["senha"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"]      = $admin["id"];
        $_SESSION["admin_usuario"] = $admin["usuario"];
        header("Location: index.php");
        exit;
    }

    $erro = "Usuário ou senha incorretos.";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Painel Admin</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body class="pagina-login">

<form method="post" class="formulario caixa-login">
    <h1>Painel Admin</h1>
    <p>Editora do Conhecimento</p>

    <?php if ($erro): ?>
        <p class="mensagem erro"><?= e($erro) ?></p>
    <?php endif; ?>

    <label>Usuário
        <input type="text" name="usuario" required autofocus>
    </label>
    <label>Senha
        <input type="password" name="senha" required>
    </label>
    <button type="submit" class="botao">Entrar</button>
    <a href="../index.php">&larr; Voltar para a loja</a>
</form>

</body>
</html>

<?php
// Configurações do banco de dados (padrão do XAMPP)
$host    = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "loja_editora";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");

// Inicia a sessão (usada no carrinho e no login do admin)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Formata um valor em reais. Ex: 49.9 -> R$ 49,90
function formatar_preco($valor) {
    return "R$ " . number_format($valor, 2, ",", ".");
}

// Protege textos antes de exibir no HTML (evita XSS)
function e($texto) {
    return htmlspecialchars($texto ?? "", ENT_QUOTES, "UTF-8");
}

// Conta quantos itens há no carrinho
function total_itens_carrinho() {
    return isset($_SESSION["carrinho"]) ? array_sum($_SESSION["carrinho"]) : 0;
}

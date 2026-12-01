<?php
// Inclua este arquivo no topo de toda página restrita do admin
require_once "../config/conexao.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

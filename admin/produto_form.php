<?php
require "verifica.php";

// Se vier ?id= na URL, é edição; senão, é cadastro novo
$id   = (int) ($_GET["id"] ?? 0);
$erro = "";

// Valores padrão do formulário
$produto = [
    "titulo" => "", "autor" => "", "descricao" => "",
    "preco" => "", "estoque" => 0, "imagem" => "", "categoria_id" => null,
];

// Carrega o produto do banco quando for edição
if ($id > 0) {
    $stmt = mysqli_prepare($conexao, "SELECT * FROM produtos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $produto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$produto) {
        header("Location: index.php");
        exit;
    }
}

// ---------- Salvando o formulário ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $produto["titulo"]       = trim($_POST["titulo"] ?? "");
    $produto["autor"]        = trim($_POST["autor"] ?? "");
    $produto["descricao"]    = trim($_POST["descricao"] ?? "");
    $produto["preco"]        = str_replace(",", ".", $_POST["preco"] ?? "0"); // aceita 49,90
    $produto["estoque"]      = (int) ($_POST["estoque"] ?? 0);
    $produto["categoria_id"] = (int) ($_POST["categoria_id"] ?? 0) ?: null;

    if ($produto["titulo"] === "") {
        $erro = "Informe o título.";
    } elseif (!is_numeric($produto["preco"]) || $produto["preco"] <= 0) {
        $erro = "Informe um preço válido.";
    } elseif ($produto["estoque"] < 0) {
        $erro = "O estoque não pode ser negativo.";
    }

    // Upload da imagem (opcional)
    if ($erro === "" && !empty($_FILES["imagem"]["name"])) {
        $extensao   = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));
        $permitidas = ["jpg", "jpeg", "png", "webp"];

        if ($_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
            $erro = "Erro ao enviar a imagem.";
        } elseif (!in_array($extensao, $permitidas)) {
            $erro = "A imagem deve ser JPG, PNG ou WEBP.";
        } elseif ($_FILES["imagem"]["size"] > 2 * 1024 * 1024) {
            $erro = "A imagem deve ter no máximo 2 MB.";
        } elseif (getimagesize($_FILES["imagem"]["tmp_name"]) === false) {
            $erro = "O arquivo enviado não é uma imagem.";
        } else {
            // Gera um nome único para não sobrescrever outras imagens
            $novoNome = uniqid("livro_") . "." . $extensao;
            move_uploaded_file($_FILES["imagem"]["tmp_name"], "../uploads/" . $novoNome);

            // Apaga a imagem antiga, se existir
            if ($produto["imagem"] && file_exists("../uploads/" . $produto["imagem"])) {
                unlink("../uploads/" . $produto["imagem"]);
            }
            $produto["imagem"] = $novoNome;
        }
    }

    if ($erro === "") {
        if ($id > 0) {
            $stmt = mysqli_prepare($conexao,
                "UPDATE produtos
                 SET titulo = ?, autor = ?, descricao = ?, preco = ?, estoque = ?, imagem = ?, categoria_id = ?
                 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssdisii",
                $produto["titulo"], $produto["autor"], $produto["descricao"], $produto["preco"],
                $produto["estoque"], $produto["imagem"], $produto["categoria_id"], $id);
        } else {
            $stmt = mysqli_prepare($conexao,
                "INSERT INTO produtos (titulo, autor, descricao, preco, estoque, imagem, categoria_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssdisi",
                $produto["titulo"], $produto["autor"], $produto["descricao"], $produto["preco"],
                $produto["estoque"], $produto["imagem"], $produto["categoria_id"]);
        }
        mysqli_stmt_execute($stmt);

        header("Location: index.php?msg=salvo");
        exit;
    }
}

$categorias = mysqli_query($conexao, "SELECT * FROM categorias ORDER BY nome");

include "topo.php";
?>

<h1><?= $id > 0 ? "Editar produto" : "Novo produto" ?></h1>

<?php if ($erro): ?>
    <p class="mensagem erro"><?= e($erro) ?></p>
<?php endif; ?>

<!-- enctype é obrigatório para enviar arquivos -->
<form method="post" enctype="multipart/form-data" class="formulario">
    <label>Título *
        <input type="text" name="titulo" value="<?= e($produto["titulo"]) ?>" required>
    </label>

    <label>Autor
        <input type="text" name="autor" value="<?= e($produto["autor"]) ?>">
    </label>

    <label>Categoria
        <select name="categoria_id">
            <option value="0">Sem categoria</option>
            <?php while ($cat = mysqli_fetch_assoc($categorias)): ?>
                <option value="<?= $cat["id"] ?>" <?= $produto["categoria_id"] == $cat["id"] ? "selected" : "" ?>>
                    <?= e($cat["nome"]) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <div class="linha">
        <label>Preço (R$) *
            <input type="text" name="preco" value="<?= e($produto["preco"]) ?>" placeholder="49,90" required>
        </label>
        <label>Estoque *
            <input type="number" name="estoque" value="<?= e($produto["estoque"]) ?>" min="0" required>
        </label>
    </div>

    <label>Descrição
        <textarea name="descricao" rows="5"><?= e($produto["descricao"]) ?></textarea>
    </label>

    <label>Imagem da capa (JPG, PNG ou WEBP, até 2 MB)
        <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp">
    </label>

    <?php if ($produto["imagem"]): ?>
        <p>Imagem atual:<br>
            <img src="../uploads/<?= e($produto["imagem"]) ?>" class="miniatura grande" alt="">
        </p>
    <?php endif; ?>

    <button type="submit" class="botao">Salvar</button>
    <a href="index.php">Cancelar</a>
</form>

<?php include "rodape.php"; ?>

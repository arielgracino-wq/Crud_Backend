<?php
require 'conexao.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = str_replace(',', '.', $_POST['preco'] ?? '0');
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome && $descricao && $categoria && $data_cadastro) {
        $stmt = $pdo->prepare(
            "UPDATE produtos
                SET nome=:nome, descricao=:descricao, categoria=:categoria,
                    quantidade=:quantidade, preco=:preco, data_cadastro=:data_cadastro
              WHERE id=:id"
        );
        $stmt->execute([
            ':nome'          => $nome,
            ':descricao'     => $descricao,
            ':categoria'     => $categoria,
            ':quantidade'    => $quantidade,
            ':preco'         => $preco,
            ':data_cadastro' => $data_cadastro,
            ':id'            => $id,
        ]);

        header('Location: index.php?msg=Produto+atualizado+com+sucesso!');
        exit;
    } else {
        $erro = 'Preencha todos os campos obrigatórios.';
    }
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: index.php?msg=Produto+nao+encontrado');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>✏️ Editar Produto #<?= $produto['id'] ?></h1>
            <a href="index.php" class="btn btn-ghost">← Voltar</a>
        </header>

        <?php if (!empty($erro)): ?>
            <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-produto" onsubmit="return validarFormulario(this);">
            <input type="hidden" name="id" value="<?= $produto['id'] ?>">

            <label>Nome do produto*
                <input type="text" name="nome" required maxlength="120"
                       value="<?= htmlspecialchars($produto['nome']) ?>">
            </label>

            <label>Descrição*
                <textarea name="descricao" required rows="3"><?= htmlspecialchars($produto['descricao']) ?></textarea>
            </label>

            <label>Categoria*
                <input type="text" name="categoria" required maxlength="80"
                       value="<?= htmlspecialchars($produto['categoria']) ?>">
            </label>

            <div class="linha">
                <label>Quantidade*
                    <input type="number" name="quantidade" required min="0"
                           value="<?= (int)$produto['quantidade'] ?>">
                </label>
                <label>Preço (R$)*
                    <input type="number" name="preco" required min="0" step="0.01"
                           value="<?= htmlspecialchars($produto['preco']) ?>">
                </label>
                <label>Data de cadastro*
                    <input type="date" name="data_cadastro" required
                           value="<?= htmlspecialchars($produto['data_cadastro']) ?>">
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>

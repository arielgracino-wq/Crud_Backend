<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = str_replace(',', '.', $_POST['preco'] ?? '0');
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome && $descricao && $categoria && $data_cadastro) {
        $stmt = $pdo->prepare(
            "INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro)
             VALUES (:nome, :descricao, :categoria, :quantidade, :preco, :data_cadastro)"
        );
        $stmt->execute([
            ':nome'          => $nome,
            ':descricao'     => $descricao,
            ':categoria'     => $categoria,
            ':quantidade'    => $quantidade,
            ':preco'         => $preco,
            ':data_cadastro' => $data_cadastro,
        ]);

        header('Location: index.php?msg=Produto+cadastrado+com+sucesso!');
        exit;
    } else {
        $erro = 'Preencha todos os campos obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>➕ Cadastrar Produto</h1>
            <a href="index.php" class="btn btn-ghost">← Voltar</a>
        </header>

        <?php if (!empty($erro)): ?>
            <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-produto" onsubmit="return validarFormulario(this);">
            <label>Nome do produto*
                <input type="text" name="nome" required maxlength="120">
            </label>

            <label>Descrição*
                <textarea name="descricao" required rows="3"></textarea>
            </label>

            <label>Categoria*
                <input type="text" name="categoria" required maxlength="80">
            </label>

            <div class="linha">
                <label>Quantidade*
                    <input type="number" name="quantidade" required min="0" value="0">
                </label>
                <label>Preço (R$)*
                    <input type="number" name="preco" required min="0" step="0.01" value="0.00">
                </label>
                <label>Data de cadastro*
                    <input type="date" name="data_cadastro" required value="<?= date('Y-m-d') ?>">
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Salvar</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>

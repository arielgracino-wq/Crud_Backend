<?php
require 'conexao.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?msg=Produto+excluido+com+sucesso!');
} else {
    header('Location: index.php');
}
exit;

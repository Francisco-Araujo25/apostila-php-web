<?php
include '../config/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar-produto.php");
    exit;
}

$id_produto = intval($_GET['id']);

// Inicia transação
$conexao->begin_transaction();

try {

    // 🔴 EXEMPLO: se existir tabela produto
    // APAGUE OU ADAPTE PARA SUA TABELA REAL
    $stmt = $conexao->prepare("DELETE FROM produto WHERE id_produto = ?");
    $stmt->bind_param("i", $id_produto);
    $stmt->execute();
    $stmt->close();

    // Agora exclui o produto
    $stmt = $conexao->prepare("DELETE FROM produto WHERE id_produto = ?");
    $stmt->bind_param("i", $id_produto);
    $stmt->execute();
    $stmt->close();

    // Confirma exclusões
    $conexao->commit();

} catch (Exception $e) {
    $conexao->rollback();
}

$conexao->close();
header("Location: listar-produto.php");
exit;

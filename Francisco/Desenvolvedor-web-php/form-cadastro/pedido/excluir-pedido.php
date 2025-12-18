<?php
include '../config/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar-pedido.php");
    exit;
}

$id_pedido = intval($_GET['id']);

// Inicia transação
$conexao->begin_transaction();

try {

    // 🔴 EXEMPLO: se existir tabela pedido
    // APAGUE OU ADAPTE PARA SUA TABELA REAL
    $stmt = $conexao->prepare("DELETE FROM pedido WHERE id_pedido = ?");
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $stmt->close();

    // Agora exclui o pedido
    $stmt = $conexao->prepare("DELETE FROM pedido WHERE id_pedido = ?");
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $stmt->close();

    // Confirma exclusões
    $conexao->commit();

} catch (Exception $e) {
    $conexao->rollback();
}

$conexao->close();
header("Location: listar-pedido.php");
exit;

<?php
include '../config/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: listar-cliente.php");
    exit;
}

$id_cliente = intval($_GET['id']);

// Inicia transação
$conexao->begin_transaction();

try {

    // 🔴 EXEMPLO: se existir tabela pedido
    // APAGUE OU ADAPTE PARA SUA TABELA REAL
    $stmt = $conexao->prepare("DELETE FROM pedido WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente);
    $stmt->execute();
    $stmt->close();

    // Agora exclui o cliente
    $stmt = $conexao->prepare("DELETE FROM cliente WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente);
    $stmt->execute();
    $stmt->close();

    // Confirma exclusões
    $conexao->commit();

} catch (Exception $e) {
    $conexao->rollback();
}

$conexao->close();
header("Location: listar-cliente.php");
exit;

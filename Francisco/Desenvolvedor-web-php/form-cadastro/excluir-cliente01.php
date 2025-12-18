<?php
require_once('./Desenvolvedor-web-php/form-cadastro/config/conexao.php');

// DEBUG: colocar true enquanto testa, depois deixar false
$debug = true;

$id_cliente = filter_input(INPUT_GET, 'id_cliente', FILTER_VALIDATE_INT);

if (!$id_cliente) {
    if ($debug) {
        echo "ID inválido ou não informado. Recebido: " . var_export($_GET, true);
        exit;
    } else {
        header("Location: listar-cliente01.php");
        exit;
    }
}

// Opcional: checar se o cliente existe antes de apagar
$check = $conexao->prepare("SELECT COUNT(*) AS qtd FROM cliente WHERE id_cliente = ?");
if (!$check) {
    die("Erro no prepare (check): " . $conexao->error);
}
$check->bind_param("i", $id_cliente);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();
$check->close();

if ($row['qtd'] == 1) {
    if ($debug) {
        echo "Cliente com id_cliente={$id_cliente} não encontrado.";
        exit;
    } else {
        header("Location: listar-cliente01.php");
        exit;
    }
}

// TENTA EXCLUIR
$sql = $conexao->prepare("DELETE FROM cliente WHERE id_cliente = ?");
if (!$sql) {
    die("Erro no prepare (delete): " . $conexao->error);
}
$sql->bind_param("i", $id_cliente);

$ok = $sql->execute();

if ($ok) {
    // quantas linhas foram afetadas?
    if ($sql->affected_rows > 0) {
        if ($debug) {
            echo "Cliente id_cliente={$id_cliente} excluído com sucesso. Linhas afetadas: " . $sql->affected_rows;
            exit;
        } else {
            header("Location: listar-cliente01.php");
            exit;
        }
    } else {
        // execute retornou true mas nenhuma linha afetada
        if ($debug) {
            echo "EXECUTOU mas nenhuma linha foi afetada. Verifique se o registro existe ou se houve trigger/constraint.";
            exit;
        } else {
            header("Location: listar-cliente01.php");
            exit;
        }
    }
} else {
    // execute retornou false → erro do MySQL
    if ($debug) {
        echo "Erro no execute(): " . $conexao->error;
        exit;
    } else {
        // para produção você pode logar o erro e redirecionar
        error_log("Erro ao apagar cliente {$id_cliente}: " . $conexao->error);
        header("Location: listar-cliente01.php");
        exit;
    }
}
?>

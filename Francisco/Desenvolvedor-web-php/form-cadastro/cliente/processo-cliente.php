<?php 

//Incluir a usando a função include do PHP e o arquivo conexao.php
include ('../config/conexao.php');

//Aqui verifica se o formulário foi enviado usando método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Captura o dado do formulário 
    $nome_cliente = $_POST['nome_cliente'];

// 2. Prepara a consulta SQL (usando o prepared statement para a segurança de dados)

$sql = "INSERT INTO `cliente`(`nome_cliente`) VALUES (?)";
// a ? é um placeholder para o valor que será inserido

//3. prepara o statement
$stmt = $conexao->prepare($sql);
//Verificar se a preparação falhou
if ($stmt === false) {
    die ("Erro ao preparar a consulta: " . $conexao->error);
}

// 4. Faz a ligação ("binding") dos parâmetros 
$stmt ->bind_param("s", $nome_cliente);

// 5. executar a consulta
if($stmt->execute()) {
    echo "Cliente **" . htmlspecialchars($nome_cliente) . "** Cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar com o cliente: " ; $stmt-> error;
}

// 6. Fecha o Statement e a conexão com o banco de dados
    $stmt->close();
    $conexao->close();

} else {
    header("Location: cadastro-cliente.php");
    exit();
}
?>
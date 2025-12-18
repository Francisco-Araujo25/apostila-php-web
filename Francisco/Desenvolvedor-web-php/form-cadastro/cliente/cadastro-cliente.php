<?php 

//Incluir a usando a função include do PHP e o arquivo conexao.php
include ('../config/conexao.php');

// Inicializar a váriavel sucesso como falso
$sucesso = false;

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
    $sucesso = true;
} 
// 6. Fecha o Statement e a conexão com o banco de dados
    $stmt->close();
    $conexao->close();

} else {
    header("Location: cadastro-cliente.php");
    exit();
}
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
</head>
<body>
    <h2>Cadastrar novo cliente</h2>
        <form action="processo-cliente.php" class="form" method="post">
            <label for="nome">Nome do cliente: </label>
            <input type="nome" id="nome" name="nome_cliente" required><br><br>

            <button type="submit" class="btn">Cadastrar Novo Cliente</button>
        </form>

        <?php 
        if ($sucesso): ?>
        <p style="color: green; font-weight:bold;">
            Cadastro realizado com sucesso
        </p>
        
        <script>
            setTimeout(function () {
                window.location.href = "listar-clientes.php";
            }, 2000);
            </script>
            <?php endif; ?>
</body>
</html>
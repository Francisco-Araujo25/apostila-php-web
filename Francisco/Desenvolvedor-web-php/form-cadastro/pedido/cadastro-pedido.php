<?php 
    include ('../config/conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de pedido</title>
</head>
<body>
    <h2>Cadastrar novo Pedido</h2>

    <form action="processo-pedido.php" class="form" method="post">

        <label for="cliente">Cliente</label>
        <select name="id_cliente" id="id_cliente">
            <option value="">Selecione</option>

<?php 
        // Consulta para buscar todos os clientes
        $sql = "SELECT * FROM cliente ORDER BY nome_cliente";
        $resultado = $conexao->query($sql);

        if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo '<option value="' . $linha['id_cliente'] . '">'
            . $linha['nome_cliente'] .
            '</option>';
            }
        }
?>


        </select>
        
        <label for="pagamento">Valor:</label><br><br>
        <input type="number" id="pagamento" name="pagamento"><br><br>

        <h1>Método de pagamento</h1><br>

        <input type="radio" id="debito" name="tipo_pagamento" value="debito">
        <label for="debito">Débito</label><br>

        <input type="radio" id="credito" name="tipo_pagamento" value="credito">
        <label for="credito">Crédito</label><br><br>

        <button type="submit" class="btn">Cadastrar Novo Pedido</button>
    </form>
</body>
</html>

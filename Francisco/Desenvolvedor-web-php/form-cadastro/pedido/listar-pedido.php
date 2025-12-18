<!DOCTYPE html>
<html lang="pr-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pedidos</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table{
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }

        .btn-editar{
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-excluir{
            background-color: #f44336;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-editar:hover, .btn-excluir:hover {opacity: 0.8;}
    </style>
</head>
<body>
    <h2>Pedidos Cadastrados</h2>

    <?php
    // Inclui o arquivo de conexao
    include ('../config/conexao.php');

    //Comando SQL para selecionar os pedidos
    $sql = "SELECT id_pedido, id_cliente, data_pedido, pagamnto, tipo_pagamento FROM pedido ORDER BY id_pedido ASC";

    //Executa a consulta
    $resultado = $conexao->query($sql);

    if ($resultado -> num_rows > 0){
        //este trecho não vai se repetir
        echo "<table>";
        echo "<tr>";
        echo "<th>ID Pedido</th>";
        echo "<th>Ação (Editar)</th>";
        echo "<th>Ação (Excluir)</th>";
        echo "</tr>";

        //Itera sobre cada linha de resultado (cada cliente)
        while($linha = $resultado->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $linha["id_pedido"] . "</td>";
            echo "<td>" . $linha["id_cliente"] . "</td>";
            echo "<td>" . $linha["data_pedido"] . "</td>";
            echo "<td>" . $linha["pagamento"] . "</td>";
            echo "<td>" . $linha["tipo_pagamento"] . "</td>";

            //Botão de EDITAR pedido: envia o ID para "editar-pedido.php"
            echo "<td><a href='editar-pedido.php?id=" . $linha["id_pedido"] . "'class='btn-editar'>Editar</a></td>";

            //Botão Excluir: Envia o ID para o arquivo "excluir-pedido.php" e pede confirmação via JavaScript
            echo "<td><a href='excluir-pedido.php?id=" . $linha["id_pedido"] . "'class='btn-excluir' onclick=\"return confirm('Tem certeza que deseja excluir o pedido " . $linha["id_pedido"] . "?');\">Excluir</a></td>";

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum pedido encontrado no banco de dados.</p>";
    }

    $conexao->close();

    ?>
    <br>
    <p><a href="cadastro-pedido.php">Voltar para o cadastro</a></p>
</body>
</html>
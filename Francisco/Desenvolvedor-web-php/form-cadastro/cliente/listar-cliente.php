<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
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
    <h2>Clientes Cadastrados</h2>

    <?php
    // Inclui o arquivo de conexao
    include ('../config/conexao.php');

    //Comando SQL para selecionar os clientes
    $sql = "SELECT id_cliente, nome_cliente FROM cliente ORDER BY id_cliente ASC";

    //Executa a consulta
    $resultado = $conexao->query($sql);

    if ($resultado -> num_rows > 0){
        //este trecho não vai se repetir
        echo "<table>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Nome do cliente";
        echo "<th>Ação (Editar)</th>";
        echo "<th>Ação (Excluir)</th>";
        echo "</tr>";

        //Itera sobre cada linha de resultado (cada cliente)
        while($linha = $resultado->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $linha["id_cliente"] . "</td>";
            echo "<td>" . $linha["nome_cliente"] . "</td>";

            //Botão de EDITAr cliente: envia o ID para "editar-cliente.php"
            echo "<td><a href='editar-cliente.php?id=" . $linha["id_cliente"] . "'class='btn-editar'>Editar</a></td>";

            //Botão Excluir: Envia o ID para o arquivo "excluir-cliente.php" e pede confirmação via JavaScript
            echo "<td><a href='excluir-cliente.php?id=" . $linha["id_cliente"] . "'class='btn-excluir' onclick=\"return confirm('Tem certeza que deseja excluir o cliente " . $linha["nome_cliente"] . "?');\">Excluir</a></td>";

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum cliente encontrado no banco de dados.</p>";
    }

    $conexao->close();

    ?>
    <br>
    <p><a href="cadastro-cliente.php">Voltar para o cadastro</a></p>
</body>
</html>
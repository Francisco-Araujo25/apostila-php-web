<?php 

include ('../config/conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $data_pedido    = $_POST['data_pedido'];
    $pagamento      = $_POST['pagamento'];
    $tipo_pagamento = $_POST['tipo_pagamento'];

    $sql = "INSERT INTO pedido (data_pedido, pagamento, tipo_pagamento)
            VALUES (?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    if ($stmt === false) {
        die("Erro ao preparar a consulta: " . $conexao->error);
    }

    $stmt->bind_param("iss", $data_pedido, $pagamento, $tipo_pagamento);

    if ($stmt->execute()) {
        echo "✔ Pedido cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar pedido: " . $stmt->error;
    }

    $stmt->close();
    $conexao->close();

} else {
    header("Location: cadastro-pedido.php");
    exit();
}
?>

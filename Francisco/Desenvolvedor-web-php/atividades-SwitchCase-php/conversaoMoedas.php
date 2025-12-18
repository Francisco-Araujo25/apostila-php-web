<?php
$valor = $_POST["valor"];
$moeda = $_POST["moeda"];

switch ($moeda) {
    case 1:
        $taxa = 5.60;
        $resultado = $valor / $taxa;
        echo "Valor em Dólar: $resultado";
        break;

    case 2:
        $taxa = 6.10;
        $resultado = $valor / $taxa;
        echo "Valor em Euro: $resultado";
        break;

    case 3:
        $taxa = 7.20;
        $resultado = $valor / $taxa;
        echo "Valor em Libra: $resultado";
        break;

    case 4:
        $taxa = 0.03;
        $resultado = $valor / $taxa;
        echo "Valor em Peso Argentino: $resultado";
        break;

    default:
        echo "Opção de moeda Inválida";
}
?>
<?php

$vendedor = $_POST['txtNome'];
$salarioBase = $_POST['salarioBase'];
$Vendas = $_POST['totalVendas'];
$comissao = 8;
$porcentagem = ($Vendas * $comissao) / 100;
$SalarioTotal = $salarioBase + $porcentagem;

echo "O vendedor " . $vendedor . " ganha " . "R$ " . number_format($salarioBase, 2, ",", ".") . "<br><br>";
echo "Total de Vendas do " .  $vendedor . " é: "  . "R$ " . number_format($Vendas, 2, ",", ".") . "<br><br>";
echo "O valor da comissão é: " . "R$ " . intVal($porcentagem) . "<br><br>";
echo "Salário Final: " . "R$ " . number_format($SalarioTotal, 2, ",", ".") . "<br><br>";
?>
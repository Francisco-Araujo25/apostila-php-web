<?php
//produto 1
    $prod1 = $_POST['txtProd1'];
    $precoUnit1 = $_POST['precoUnit1'];
    $estqInicial1 = $_POST['estoque1'];
    $qtdVendida1 = $_POST['qtdVendas1'];

//produto 2
    $prod2 = $_POST['txtProd2'];
    $precoUnit2 = $_POST['precoUnit2'];
    $estqInicial2 = $_POST['estoque2'];
    $qtdVendida2 = $_POST['qtdVendas2'];

//Operação
    $totalProd1 = $qtdVendida1  * $precoUnit1;
    $totalProd2 = $qtdVendida2  * $precoUnit2;

    $totalVenda =  $totalProd1 + $totalProd2;

    $estoque1 = $estqInicial1 - $qtdVendida1;
    $estoque2 = $estqInicial2 - $qtdVendida2; 
    
     echo " Produto: " . $prod1 . "<br>" . $qtdVendida1 . " Unidades Vendidas" . " - " . " Total: " . " R$ " . number_format($totalProd1, "2", ",", ".") . "<br>" . " Estoque atualizado: " . $estoque1  . "<br><br>";

     echo " Produto: " . $prod2 . "<br>" . $qtdVendida2 . " Unidades Vendidas" . " - " . " Total: " . " R$ " . number_format($totalProd2, "2", ",", ".") . "<br>" . " Estoque atualizado: " . $estoque2 . "<br><br>";

     echo " Valor total da venda: " . " R$ " . number_format($totalVenda, "2", ",", "." );

?>
  
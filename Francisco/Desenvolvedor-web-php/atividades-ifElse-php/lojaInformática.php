<?php 

$valorCompra = 550;

if ($valorCompra < 100) {
    echo "Sem Desconto";
} else if ($valorCompra >= 100 && $valorCompra <= 500) { 
    echo "10% de desconto";
}
if ($valorCompra > 500) {
    echo "20% de desconto";
}

?>
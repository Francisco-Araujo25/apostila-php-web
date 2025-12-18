<?php 

$consumo = 302;

if ($consumo < 150) {
    echo "Baixo Consumo";
} else if ($consumo >= 150 && $consumo <= 300) {
    echo "Consumo Moderado";
} 
 if ($consumo > 300) {
    echo "Alto consumo";
}


?>
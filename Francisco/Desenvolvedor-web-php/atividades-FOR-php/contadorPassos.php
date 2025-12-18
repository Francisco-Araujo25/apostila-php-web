
<?php

$numPassos = $_POST['numPassos'];
$numMin = $_POST['numMin'];
$cont =0;

for ($i = 1;  $numMin >= $i;  $i++ ) { 
     $cont+=$numPassos;
    echo  "minuto " . $i . ": " . $cont .  "<br>";
}

echo  "Total de passos: " . $cont;
?>
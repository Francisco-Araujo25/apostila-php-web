
<?php

$numPassos = $_POST['numPassos'];
$numMin = $_POST['numMin'];
$i = 1;
$cont = 0;
while ($numMin >= $i) { 
    $i++;
    $cont+=$numPassos;
    echo  "minuto " . $i . ": " . $cont .  "<br>";
}

echo  "Total de passos: " . $cont;
?>
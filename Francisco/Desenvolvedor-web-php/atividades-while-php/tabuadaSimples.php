<?php 

$num = $_POST['num'];
$i = 1;
$cont = $num;

while ($i >= 1 && $i <= 10) {

    echo $num . " x " . $i .  " = " . $cont . " <br> ";
     
    $i++;
    $cont+=$num;
    
    
}

?>

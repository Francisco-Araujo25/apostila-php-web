<?php 

$num = $_POST['num'];
$cont = $num;


for ($i = 1;  $i >= 1 && $i <= 10; $i++ ) {
    $cont+=$num;
    echo $num . " x " . $i .  " = " . $cont . " <br> ";
}

?>

<?php 

    $x = 9;
    $y = 2;

    $soma = $x + $y;
    
    echo $x . " + "  . $y  . " = " . $soma . "<br>";
    echo $x . " - "  . $y  . " = " . $x - $y . "<br>";
    echo $x . " x "  . $y  . " = " . $x * $y . "<br>";
    echo $x . " / "  . $y  . " = " . $x / $y . "<br>";
    echo $x . " % "  . $y  . " = " . $x % $y . "<br>"; //resto


    //prioridade ()
    $media = ($x + $y) / 2;
    echo "A média é : " . "(" . $x . " + " . $y . ")" . " / 2 " . " = " . $media . "<br>"; 

    //potenciação
    echo "O resultado da potenciação é " . pow($x, $y) . "<br>";

    echo " O resultado da Raiz Quadrada é " . sqrt($x) . "<br>";

    echo " Arrendodar o número " . round(4.65) . "<br>";
?>

<?php

$nome = $_POST['txtNome'];
$n1 = $_POST['numNota1'];
$n2 =  $_POST['numNota2'];
$n3 = $_POST['numNota3']; 
$media = ($n1 + $n2 + $n3) / 3;

echo "O aluno " . $nome . " teve a média final  " . number_format($media, 1, ",", ".");
?>


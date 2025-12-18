<?php 

$usuario = "Francisco";
$senha = 1234;

if ( $usuario == "Francisco" && $senha == 1234) {
    echo "Acesso permitido!";
} else if ($usuario != "Francisco") {
    echo "Usuário inválido";
}
if ($senha != 1234) {
    echo "Senha Incorreta";
}
?>


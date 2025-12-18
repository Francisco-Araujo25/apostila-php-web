<?php 

$numeros = [
    "10", 
    "20", 
    "30",
    "40",
    "50",
    "60",
    "70",
    "80"
];
$tamanhoVetor = count($numeros);
$maiorValor = $numeros[0];

for ($i = 1; $i < count($numeros); $i++) {
    if ($numeros[$i] > $maiorValor) {
        $maiorValor = $numeros[$i];
    }
}

echo "O maior número do vetor é: " . $maiorValor;

?>
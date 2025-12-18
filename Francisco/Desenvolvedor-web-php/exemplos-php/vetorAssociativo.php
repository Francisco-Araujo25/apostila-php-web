<?php

$nomeIdades = [
    "Ana" => 20,   
    "Carlos" => 22,
    "Fernanda" => 19
];

// $nome recebe a chave (string)
// $idade recebe o valor associado

foreach ($nomeIdades as $nome => $idade) {

    echo "Nome: $nome - Idade: $idade anos <br>";
}

?>
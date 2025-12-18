<?php 

$produtos = [ 
    "arroz" => 25,
    "feijão" => 8,
    "açucar" => 4
];

foreach ($produtos as $indice => $preco) {
    echo  "Produto: $indice - Preço: $preco <br>";
}

?>
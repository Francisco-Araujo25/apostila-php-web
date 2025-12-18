<?php 

$produto = "alface";
$categoria;

$produto = strtolower($produto);

switch ($produto) {
    case "maça":
        $categoria = "fruta";
        break;
    case "banana":
        $categoria = "fruta";
        break;
    case "cenoura":
        $categoria = "legume";
        break;
    case "alface":
        $categoria = "verdura";
        break;
    case "arroz":
        $categoria = "grao";
        break;

        default:
        $categoria= "Produto não encontrado na categoria";
    }

    echo $categoria;


?>
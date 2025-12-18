<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador Progressivo</title>
</head>
<body>
    <form class="form" method="post">

    <label for="number">Digite um numero inteiro positivo: </label><br>
    <input type="number" id="number" name="number"><br><br>

    <button type="submit">Enviar</button>
   
    </form>

</body>
</html>

<?php 
    if($_SERVER['REQUEST_METHOD']=='POST') {

        $num = $_POST['number'];
        $i = 1;

    while ($i <= $num) { 
        echo $i . "<br>";
        $i++;
    }
}

?>
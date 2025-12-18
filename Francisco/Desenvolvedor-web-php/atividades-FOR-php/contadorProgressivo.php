<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador Progressivo</title>

    <link rel="stylesheet" href="../globals.css">
</head>
<body>
    <header>
        <div class="header-content">
      <h2>Atividades PHP web</h2>
      <nav>
        <ul>
          
           <div class="links">
              <a href="../atv1-phpweb/calculoMedia.html">Cálculo Média</a>
            
              <a href="../atv2-phpweb/comissao.html">Cálculo Comissão</a>

              <a href="../atv3-phpweb/estoqueVendas.html">Cálculo Estoque e Vendas</a>

             <a href="./contadorPassos.php">Contador de Passos</a>

             <a href="./tabuadaSimples.html">Tabuada Simples</a>

             <a href="./contadorProgressivo.php">Contador Progressivo</a>

              <a href="../exemplos-html/form1.html">Formulário</a>
          </div>
          </div>
     </header>

     <h1>Contador Progressivo</h1>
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
        

    for ($i = 1;  $i <= $num; $i++ ) { 
        echo $i . "<br>";
    }
}

?>
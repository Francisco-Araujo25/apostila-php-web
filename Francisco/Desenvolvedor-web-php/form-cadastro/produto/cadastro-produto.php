<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro do Produto</title>
</head>
<body>
    <h2>Cadastrar novo Produto</h2>
        <form action="processo-produto.php" class="form" method="post">
            <label for="nome_produto">Nome do Produto: </label>
            <input type="nome_produto" id="nome_produto "name="nome_produto"><br><br>

            <label for="desc_produto">Descrição do Produto:</label><br>
            <textarea id="desc_produto" name="desc_produto" rows="4" cols="50" placeholder="Digite a descrição  do produto..." required></textarea>
            <br><br>

            <label for="preco_produto">Preço do Produto: </label>
            <input  type="number" step="0.01" id="preco_produto" name="preco_produto" required><br><br>

            

            <button type="submit" class="btn">Cadastrar Novo Produto</button>
        </form>
</body>
</html>
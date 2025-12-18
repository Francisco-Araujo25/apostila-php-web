<?php
include ('../config/conexao.php'); // Inclui a conexão com o banco

$produto = null;
$mensagem = '';
// Verifica se o ID foi passado via GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_produto = intval($_GET['id']);
    
    // SQL para buscar os dados atuais do produto
    $sql_busca = "SELECT id_produto, nome_produto, desc_produto, preco_produto FROM produto WHERE id_produto = ?";
    $stmt_busca = $conexao->prepare($sql_busca);
    $stmt_busca->bind_param("i", $id_produto);
    $stmt_busca->execute();
    $resultado = $stmt_busca->get_result();
    
    if ($resultado->num_rows === 1) {
        // Atribui os dados do produto à variável $produto
        $produto = $resultado->fetch_assoc();
    } else {
        $mensagem = "produto não encontrado.";
    }
    $stmt_busca->close();

} else if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Se a requisição for POST, o formulário de edição foi enviado
    
    $id_produto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
   $preco_raw = $_POST['preco_produto'] ?? '';
    $preco_raw = str_replace(',', '.', $preco_raw);
    $novo_preco = floatval($preco_raw);

        if (!$id_produto || $novo_preco <= 0) {
            $mensagem = "Preço inválido.";
        }else {

        $sql_update = "UPDATE produto SET preco_produto = ? WHERE id_produto = ?";
        $stmt_update = $conexao->prepare($sql_update);

        if (!$stmt_update) {
            die("Erro no prepare: " . $conexao->error);
        }

        // d = double | i = integer
        $stmt_update->bind_param("di", $novo_preco, $id_produto);

        // 'si' indica string (nome) e integer (id)
        $stmt_update->bind_param("si", $novo_preco, $id_produto);
        
        if ($stmt_update->execute()) {
            $mensagem = "produto **" . htmlspecialchars($novo_produto) . "** atualizado com sucesso!";
            
            // Recarrega os dados do cliente após a atualização para exibir o novo nome no formulário
            // (Isso é opcional, mas melhora a experiência do usuário)
            $sql_busca_atualizada = "SELECT id_produto, nome_produto, desc_produto, preco_produto FROM produto WHERE id_produto = ?";
            $stmt_busca_atualizada = $conexao->prepare($sql_busca_atualizada);
            $stmt_busca_atualizada->bind_param("i", $id_produto);
            $stmt_busca_atualizada->execute();
            $produto = $stmt_busca_atualizada->get_result()->fetch_assoc();
            $stmt_busca_atualizada->close();
            
        } else {
            $mensagem = "Erro ao atualizar produto: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
} else {
    // Caso a página seja acessada sem ID e sem POST
    $mensagem = "ID do produto não especificado.";
}

// Fecha a conexão antes de renderizar o HTML
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar produto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        input[type="text"] { padding: 8px; width: 300px; margin-top: 5px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <h2>Editar produto</h2>

    <?php 
    // Exibe a mensagem de sucesso ou erro, se houver
    if (!empty($mensagem)) {
        $class = (strpos($mensagem, 'OK') !== false) ? 'success' : 'error';
        echo "<div class='message $class'>$mensagem</div>";
    }
    
    // Se os dados do cliente foram carregados com sucesso, exibe o formulário
    if ($produto) {
    ?>
    
    <form action="editar-produto.php" method="POST">
        
        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente['id_produto']); ?>">
        
        <label for="nome">ID produto:</label>
        <input type="text" value="<?php echo htmlspecialchars($produto['id_produto']); ?>" disabled><br><br>
        
        <label for="preco_produto">Preço do Produto:</label>
        <input type="text" id="preco_produto" name="preco_produto" value="<?php echo htmlspecialchars($produto['preco_produto']); ?>" required><br><br>
        
        <button type="submit">Salvar Edição</button>
    </form>
    
    <?php
    } 
    ?>

    <br>
    <p><a href="listar-produto.php">← Voltar para a Lista de Clientes</a></p>
</body>
</html>

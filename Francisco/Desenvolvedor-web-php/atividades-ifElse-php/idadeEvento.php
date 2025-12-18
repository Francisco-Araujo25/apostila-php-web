<?php  

$idade = 19;

if ($idade >= 18) {
    echo "Pode entrar no evento";
} else if ($idade >= 16 && $idade < 18) {
    echo "Precisa de autorização dos pais";
} if ($idade < 16) {
    echo "Não pode entrar";
}
?>
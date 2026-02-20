<?php
$valor1 = "10";
$valor2 = "25";
 // esse proprietario "is_numeric" serve para verificar se é um número ou não
if(is_numeric($valor1) && is_numeric($valor2)){

$soma = $valor1 + $valor2;
echo  "Resultado do nosso professor Luan:  .$soma";

}else{
    echo "Erro: esse aí é uma mistura que está fazendo, conferir primeiro";
}





?>

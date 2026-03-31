<?php 
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $valor01 = $_POST["valor01"];
    $valor02 = $_POST["valor02"];

    if($valor01 == 0 && $valor02 == 0){
        $divisao_por_zero = true;
    }
    $soma = $valor01 + $valor02;
    $menos = $valor01 - $valor02;
    $vezes = $valor01 * $valor02;
    $div = $valor01 / $valor02;
    //echo: Saida
    //$variavel: declaração da variavel
    //if($_SERVER['REQUEST_METHOD'] == "POST"){} serve para executar este bloco de codigo SE a condição for verdadeira no caso o metodo do Resquest for POST
    echo "A soma é $soma<br>";
    echo "A subtração é $menos<br>";
    echo "A multiplicação é $vezes<br>";
    echo "A divisão é $div<br>";
}
?>
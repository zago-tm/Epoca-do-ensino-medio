<?php
$opcao=$_POST['opcao'];//VAriaveu para saber qual opção foi escolida
$n1=$_POST['n1'];//Variave para receber o primeiro numero
$n2=$_POST['n2'];//Variave para receber o segundo numero
$r=0;

switch($opcao){//Faz o comando escrito conforme foi escolido no html
    case '+':
        $r= $n1 + $n2;
        echo "O resultado da soma é: $r";
        break;

    case '-':
        $r= $n1 - $n2;
        echo "O resultado da subtração é: $r";
        break;

    case '*':
        $r= $n1 * $n2;
        echo "O resultado da multiplicação é: $r";
        break;

    case '/':
        $r= $n1 / $n2;
        echo "O resultado da divisão é: $r";
        break;

    default:
    echo "opção invalida";                
};
?>
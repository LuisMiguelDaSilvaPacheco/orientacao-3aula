<?php

$num1 = readline("Informe o número 1");
$num2 = readline("Informe o número 2");
$soma = somar($num1, $num2);

function somar($n1, $n2=0){
    $soma = $n1 + $n2;
    return $soma;
}
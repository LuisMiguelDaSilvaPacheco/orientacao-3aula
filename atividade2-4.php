<?php

function media($num1, $num2, $num3)
{
    $media = (($num1 * 3) + ($num2 * 5) + ($num3 * 2)) / 10;
}

$num1 = readline('Diga um número');
$num2 = readline('Diga outro número');
$num3 = readline('Diga mais um número');

$mediaPonderada = media($num1, $num2, $num3);

print "O resultado dessa média ponderada é $mediaPonderada";
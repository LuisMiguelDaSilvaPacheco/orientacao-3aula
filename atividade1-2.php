<?php

function areaCirculo($raio)
{
    $area = 3.14 * ($raio * $raio);
    return $area;
}
function circunferenciaCirculo($raio)
{
    $circunferencia = 2 * 3.14 * $raio;
    return $circunferencia;
}

for ($i = 0; $i < 3; $i++) {

    $raio = readline('Diga o Raio (Em cm) de um círculo qualquer: ');
    $area = areaCirculo($raio);
    $circunferencia = circunferenciaCirculo($raio);

    print "A área desse círculo é $area e a circunferência dele é $circunferencia \n\n";
}
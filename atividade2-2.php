<?php

function areaRetangulo($X, $Y)
{
    $area = $X * $Y;
    return $area;
}
function perimetroRetangulo($X, $Y)
{
    $perimetro = (2 * $X) + (2 * $Y);
    return $perimetro;
}

for ($i = 0; $i < 3; $i++) {

    $X = readline('Diga a altura (Em cm) de um retângulo qualquer: ');
    $Y = readline('Diga a base (Em cm) de um retângulo qualquer: ');
    $area = areaRetangulo($X, $Y);
    $perimetro = perimetroRetangulo($X, $Y);

    print "A área desse retângulo é $area e o perímetro dele é $perimetro \n\n";
}
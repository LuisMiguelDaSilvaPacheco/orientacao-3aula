<?php

function cidades($nome, $habitantes, $area, $altitude, $estado)
{
    $cidade = "$nome | $habitantes | $area | $altitude | $estado";
    return $cidade;
}

for ($i = 0; $i < 5; $i++) {


    $nome = readline('Diga o nome da sua cidade: ');
    $habitantes = readline('Diga quantos habitantes sua cidade tem: ');
    $area = readline('Diga a área da sua cidade (em Km²): ');
    $altitude = readline('Diga a altitude da sua cidade (em metros): ');
    $estado = readline('Diga o estado da sua cidade: ');

    $cidade = cidades($nome, $habitantes, $area, $altitude, $estado);

    print "$cidade\n";
}

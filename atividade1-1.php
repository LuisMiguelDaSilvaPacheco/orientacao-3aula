<?php

function fatorial($num)
{

    $fatorial = 1;

    for ($i = $num; $i > 0; $i--) {
        $fatorial = $fatorial * $i;
    }

    return $fatorial;
}

do {

    $num = readline('Diga um número e eu lhe direi seu fatorial: ');
    $fatorial = fatorial($num);

    print "O fatorial desse número é $fatorial \n\n";
} while ($num > 0);

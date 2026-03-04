<?php

function Fx($X)
{
    $Fx = (5 * $X) + (2 * $X) + 3;

    return $Fx;
}

for ($i=0; $i < 5; $i++) { 
    $X = readline('Diga um valor de X: ');
    $Fx = Fx($X);

    print "O resultado da função foi $Fx \n\n";
}
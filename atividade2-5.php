<?php

function divisivel ($dividendo, $divisor){
    if ($dividendo % $divisor == 0) {
        return true;
    } else {
        return false;
    }
}

function divisores ($dividendo){
    for ($i=$dividendo; $i != 0 ; $i--) { 
        if (divisivel($dividendo, $i)) {
            print "$i, ";
        }
    }

    print "\n";
}

$dividendo = readline('Diga um número e eu direi seus divisores: ');

divisores($dividendo);
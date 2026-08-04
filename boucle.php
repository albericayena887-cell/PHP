<?php
// for each est principalement pour les tableauxforeach ($tableau as $x) ne donne que la valeur. Ici on écrit as $classe => $eleve
$eleves=[
    "CM1"=> "jean",
    "CM2"=> "léa",
];
foreach($eleves as $classe => $eleve) {
    echo "-"."$eleve est dans la $classe \n";
}
//var_dump() affiche le type et la valeur d'une variable, ce qui est pratique pour déboguer :
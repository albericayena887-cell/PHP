<?php
$heure = (int) readline("Entrez votre heure:");
if (($heure>=9 && $heure< 12)||( $heure>= 14 && $heure< 17)) {

echo "Magasin ouvert";
} else{
    echo "Magasin fermé";
}

//var_dump() affiche le type et la valeur d'une variable, ce qui est pratique pour déboguer :

?>
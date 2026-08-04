<?php
$eleves = [
    "CM2" => ["Jean", "Marc"],
    "CM1" => ["Emilie", "Marcelin"],
];
foreach($eleves as $classe => $liste) {
    echo" $classe:\n";
    foreach($liste as $eleve){
        echo "-$eleve\n";

    }
    

};
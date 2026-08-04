<?php
/*function height($name,$height) {
    echo" Il s'appelle $name et mesure $height comme taille\n";
}
height("Roussel","1,80");
height("camélia","1,45");
height("horlane","1,45");

function pays($name,$nation="BENIN") {
  echo"je m'appelle $name et je viens du $nation\n";
}
pays("rOUSSEL");
pays("Camélia","FRANCE");
strrev()
strtolower()


*/


/*
$mot=readline("Entrez un mot:");
$inverse =strtolower(strrev($mot));
if($mot===$inverse) {
    echo"c'est un palindrome";
} else{
    echo" c'est pas un palindrome";
}

*/


//var_dump() affiche le type et la valeur d'une variable, ce qui est pratique pour déboguer :


/*
$notes = [10, 20, 13];

$somme = array_sum($notes);            // 43
$nombre = count($notes);               // 3
$moyenne = round($somme / $nombre, 2); // 14.33
*/
/*
$premiere_lettre = substr("merde", 3, 2); 
echo $premiere_lettre ; // de
$etoiles = str_repeat("*", 5); // "*****"
*/
/*

function bonjour(...$prenoms){
                foreach($prenoms as $p){
                    echo 'Bonjour ' .$p. '<br>';
                }
            }
            
            bonjour('Mathilde', 'Pierre', 'Victor');

*/
while(true) {

$mots= readline("Entrez un mot:");


if ($mots==="") { 
    exit("fin de programme\n");
}

if (strtolower($mots)===strtolower(strrev($mots))) {
    echo"C'est un palindrome\n";
} else{
    echo"ce n'est pas un palindrome\n";
}


}


?>
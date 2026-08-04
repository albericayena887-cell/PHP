<?php
$recipe = 'Etape 1 : des flageolets ! Etape 2 : de la saucisse toulousaine';
$lenght=strlen($recipe);
//echo"La $recipe possède $lenght caractères";
$recape= "elle t'aime pas";
$remplace=str_replace("e","F",$recape);
//echo"\"$remplace";

// Enregistrons les informations de date dans des variables
/*
$day = date('d');
$month = date('m');
$year = date('Y');

$hour = date('H');
$minute = date('i');

// Maintenant on peut afficher ce qu'on a recueilli
echo 'Bonjour ! Nous sommes le ' . $day . '/' . $month . '/' . $year . 'et il est ' . $hour. ' h ' . $minute;
?>
*/
$hhh="h";
$time = date("H\h i");
echo"$time";
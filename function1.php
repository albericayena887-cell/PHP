<?php
$notes=[10,20,13];
array_push($notes,15,17);
array_reverse($notes);
sort($notes);
print_r($notes);
$moyenne= round(array_sum($notes)/count($notes), 2);
// var_dump($moyenne); = float(14)  c'est pas important ça 
echo" la moyenne donne: $moyenne ";




?>
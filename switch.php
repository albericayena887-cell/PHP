<?php
$action= readline("vos options ( 1: attaquer, 2: defendre, 3: passer) :");
switch ($action) {
    case 1:
        echo"j'attaque";
        break;
    case 2:
        echo "je defends";
        break;
    case 3:
        echo "je passe";    
        break;
    default:
        echo"passe ton chemin"; 
        }  
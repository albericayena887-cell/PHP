<html>
    <head>
        <meta charset="utf-8"/>
        <title>Ceci est une page HTML de test</title>
    </head>

    <body>
        <h2>Page de test</h2>
        <p>
            Cette page contient <strong>uniquement</strong> du code HTML.<br/>
          

            Voici quelques petits tests : 


        </p>
        <?php
        $userAge='17';
        $userAge="15";
        $userAges=55;
        $variable = "Mon'nom'est Mathieu";
        $variables = "Je m'appelle Mathieu";
        $isAuthor = true;
        $isAdministrator = false;
        echo"$userAge";
        echo"$userAge";
        echo$variable;
        echo$variables;
        
        echo($isAdministrator);
        $number = 10;
        $result = ($number + 5) * $number;
        echo"$result";



        ?>
       
        <?php 
        echo "Bonjour mathieu et bienvenue sur le site !";
        
        ?>

        <ul>
            <li style="color: blue;">Texte en bleu</li>
            <li style="color: red;">Texte en rouge</li>
            <li style="color: green;">Texte en vert</li>
        </ul>
    </body>
</html>
<?php
$recipes=[
['cassoulet','mathieu'],
['poulet-braisé','jean'],
['spaghetti','philippe'],
['Riz','Ross']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Affichage des recipes</title>
</head>
<body>
    <ul>
        <?php
        
        $lines=4;
        $counter=0;
        while($counter < $lines){?> 
       <li><?php echo $recipes[$counter][0].' '.$recipes[$counter][1];?></li>
        <?php $counter++; }?>
        
        
        



    </ul>
    
</body>
</html>
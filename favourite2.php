<?php
    $favourites = ["Rock Climbing","Volleyball","Basketball","Table Tennis","Golf"];
    $intro ="Here is a list of my favourite sports:";
    $highlight = true; 
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favourites List</title>
</head>
<body>
    <?=$intro?>
    <ol>
        <?php foreach($favourites as $index=>$fav):?>
            <li<?=$index==0 && $highlight ?"style='color:blue'":""?>><?=$fav ?></li>
            <!-- /*when index==0,which is */ -->
        <?php endforeach;?>
    </ol>
</body>
</html>
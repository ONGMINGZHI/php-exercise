<?php
        $favourites=["The Silent Patient","Pride and Prejudice","Letters to Sam","The Little Prince","Sherlock Holmes"];
        $intro ="Here is a list of my favourite books:";
        $highlight =true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?="<h1>$intro</h1>";?>

    <ol>
        <?php
            foreach($favourites as $index => $item){
                if ($highlight && $index === 0 ){
                    echo"<li><span style = 'color :blue;'>$item</span></li>";
                }else{
                    echo"<li>$item</li>";
                }
            }
        ?>
    </ol>

</body>
</html>


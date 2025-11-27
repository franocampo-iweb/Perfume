<?php
$price = 3000;
$ethanol = ['85–95%', '70–85%', '80–90%', '80–90%'];
$perfume = "Chanel Bleu de Chanel";
switch ($perfume)
{
    case 'Chanel Bleu de Chanel':
        $ethanol = "Chanel Bleu de Chanel has $ethanol[0] of ethanol";
        break;
    case 'Dior Sauvage':
        $ethanol = "Dior Sauvage has $ethanol[1] of ethanol";
        break;
    case 'Creed Aventus':
        $ethanol = "Creed Aventus has $ethanol[2] of ethanol";
        break;
    case 'Tom Ford Oud Wood':
        $ethanol = "Tom Ford Oud Wood has $ethanol[3] of ethanol";
        break;
    default:
        $offer = "Buy 3 Get 1 for Free";
}

?>
<!DOCTYPE html>
<html>
     <head>
        <link rel="stylesheet" href="styles.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width , initial-scale=1">
        <title>FRAgraNce Shop</title>
    </head>
    <body>
        <h1> FRAgraNce Shop</h1>
        <h2> Ethanol (Alcohol) per Perfume </h2>
        <p>
            <?php 
                
                if (isset($ethanol)) { 
                    echo $ethanol; 
                } else { 
                    echo $offer; 
                }
            ?>
        </p>

        <h2>Price of Selected Perfume</h2>

        <p>
            <?php
                $counter = 1;
                $bottles = 5;
                $price = 3000;

                while ($counter <= $bottles)
                {
                    echo ($counter);
                    echo (' bottle(s) of perfume cost PHP ');
                    echo ($price * $counter);
                    echo ('<br>');
                    $counter++;
                }
            ?>
        </p> 
    </body>
    <?php include 'includes/footer.php' ?>
</html>

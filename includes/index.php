<?php
?>
<!DOCTYPE html>
<html>
    <head>
        <title> The Gift Shop </title>
        <link rel = "stylesheet" href = "css/style.css">
    </head>
    <?php include "header.php" ?>
    <body>
        <h1> The Gift Shop </h1>
        <h2> <? echo $greeting; ?></h2>
        <p> You must buy <b> <?php $quantity ?></b> packs of <b><? echo $item ?></b></p>
        <p> Discounted Price (per item): <?php echo $discounted ?> </p>
        <p> Normal Price (per item): <?php echo $normal_price ?> </p>
        <p> Total Usual Price: <b> <?php echo $usual_price ?></b></p>
        <p> Total Offer price: <b> <? echo $offer_price ?> </b></p>
        <p class = "saving" > You save: <b> <?php echo $saving ?></b></p>
</div>
        <?php include "includes/footer.php"; ?>
    </body>
</html>


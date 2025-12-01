<?php 
$username = Chriztia;
$greeting = "Hello," .$username;
$offer = [
    'Bear' => 150,
    'Flowers'=> 80,
    'Chocolates' => 100
];
$item = $offer [0];
$quantity = $offer [1];
$normal_price = $offer [2];
$discounted = [3];
$usual_price = $quantity * $normal_price;
$offer_price = $quantity * $discounted;
$saving = $usual_price - $offer_price


?>


<!DOCTYPE html>
<html?>
  <head>
    <title>The Gift Store</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
     <?php include "header.php" ?>
     <?php include "includes/footer.php"; ?>
  </body>
  </html>



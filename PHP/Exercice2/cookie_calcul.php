<?php

$pommes = isset($_COOKIE['pommes']) ? $_COOKIE['pommes'] : 0;
$poires = isset($_COOKIE['poires']) ? $_COOKIE['poires'] : 0;
$peches = isset($_COOKIE['peches']) ? $_COOKIE['peches'] : 0;
$bananes = isset($_COOKIE['bananes']) ? $_COOKIE['bananes'] : 0;


$total = ($pommes * 1) + ($poires * 1.5) + ($peches * 2) + ($bananes * 1);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Total du panier</title>
</head>
<body>
    <h2>Le total de votre panier: <?php echo $total; ?> Euro.</h2>
    
    <a href="cookie_ajout.php">Modifier mon panier</a><br>
    <a href="cookie_init.php">Vider mon panier</a>
</body>
</html>
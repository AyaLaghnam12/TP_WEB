<?php

if (isset($_GET['produit'])) {
    $produit = $_GET['produit'];
    
   
    if (isset($_COOKIE[$produit])) {
        setcookie($produit, $_COOKIE[$produit] + 1, time() + 86400, "/");
    } else {
        setcookie($produit, 1, time() + 86400, "/");
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter au panier</title>
</head>
<body>
    <h2>Ajouter à votre commande</h2>
    <form action="cookie_ajout.php" method="get">
        <button type="submit" name="produit" value="pommes">1 Kg pommes (1 E)</button>
        <button type="submit" name="produit" value="poires">1 Kg poires (1,5 E)</button>
        <button type="submit" name="produit" value="peches">1 Kg pêches (2 E)</button>
        <button type="submit" name="produit" value="bananes">1 Kg bananes (1 E)</button>
    </form>
    
    <h2>Votre commande</h2>
    <?php
  
    $pommes = isset($_COOKIE['pommes']) ? $_COOKIE['pommes'] : 0;
    $poires = isset($_COOKIE['poires']) ? $_COOKIE['poires'] : 0;
    $peches = isset($_COOKIE['peches']) ? $_COOKIE['peches'] : 0;
    $bananes = isset($_COOKIE['bananes']) ? $_COOKIE['bananes'] : 0;
    
    echo "<p>$pommes Kg pomme(s)</p>";
    echo "<p>$poires Kg poire(s)</p>";
    echo "<p>$peches Kg pêche(s)</p>";
    echo "<p>$bananes Kg banane(s)</p>";
    ?>
    
    <a href="cookie_calcul.php">Voir le total</a><br>
    <a href="cookie_init.php">Vider mon panier</a>
</body>
</html>

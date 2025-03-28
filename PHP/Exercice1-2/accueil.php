<?php
session_start();

if ($_SESSION['CONNECT'] != 'OK') {
    header('Location: connexion.php');
    exit;
}

$login = $_SESSION['login'];
$password = $_SESSION['password'];


echo "<h1>Bienvenue, " . $login . "!</h1>";
echo "<p>Votre session est active.</p>";
?>


<a href="validation.php?afaire=deconnexion">Se déconnecter</a>

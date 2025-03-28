<?php
session_start();


define('USERLOGIN', 'AmineLST');
define('USERPASS', '$12345S');


$login = $_POST['login'];
$password = $_POST['mdp'];


if ($login == USERLOGIN && $password == USERPASS) {
    
    $_SESSION['CONNECT'] = 'OK';
    $_SESSION['login'] = $login;
    $_SESSION['password'] = $password;

    
    header('Location: accueil.php');
    exit;
} else {
    
    header('Location: connexion.php?error=1');
    exit;
}
?>

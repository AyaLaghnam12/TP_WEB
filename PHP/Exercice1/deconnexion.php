<?php
session_start();
if (isset($_GET['afaire']) && $_GET['afaire'] == 'deconnexion') {
   
    session_destroy();
    setcookie('login', '', time() - 3600); 
    setcookie('password', '', time() - 3600); 

    header("Location: connexion.php?message=Vous êtes déconnecté");
    exit();
}

if (isset($_POST['login']) && isset($_POST['password'])) {

}
?>
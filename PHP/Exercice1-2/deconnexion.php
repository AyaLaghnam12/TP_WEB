<?php
session_start();


if (isset($_GET['afaire']) && $_GET['afaire'] == 'deconnexion') {
    
    session_unset();
    session_destroy();

    $_SESSION['message'] = "Vous êtes déconnecté.";
    header('Location: connexion.php');
    exit;
}
?>

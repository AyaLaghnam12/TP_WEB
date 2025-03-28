<?php
session_start();
include('config.php');

$login = $_POST['login'];
$password = $_POST['password'];
$remember = isset($_POST['remember']) ? true : false;

if ($login == USERLOGIN && $password == USERPASS) {
    
    if ($remember) {
        setcookie('login', $login, time() + 30*24*60*60);
        setcookie('password', $password, time() + 30*24*60*60); 
    }

    $_SESSION['CONNECT'] = 'OK';
    $_SESSION['login'] = $login;
    $_SESSION['password'] = $password;

    
    $file = fopen("$login.txt", "a");
    fwrite($file, "Login: $login\n");
    fwrite($file, "Date de connexion: " . date('Y-m-d H:i:s') . "\n");
    fclose($file);

    header("Location: accueil.php");
} else {
    echo "Identifiants incorrects!";
}
?>

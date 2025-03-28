<?php
session_start();
if ($_SESSION['CONNECT'] != 'OK') {
    header("Location: connexion.php");
    exit();
}

$login = $_SESSION['login'];


$file = "$login.txt";
if (file_exists($file)) {
    $content = file($file);
    $lastVisit = end($content); 
    $visitCount = count($content) / 2; 
} else {
    $lastVisit = "Aucune visite enregistrée.";
    $visitCount = 0;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>

<h2>Bonjour, <?php echo htmlspecialchars($login); ?>!</h2>
<p>Nombre de visites: <?php echo $visitCount; ?></p>
<p>Date de dernière visite: <?php echo $lastVisit; ?></p>

<p><a href="validation.php?afaire=deconnexion">Se déconnecter</a></p>

</body>
</html>

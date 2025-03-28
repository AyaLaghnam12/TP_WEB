<?php

$login = '';
$password = '';
if (isset($_COOKIE['login']) && isset($_COOKIE['password'])) {
    $login = $_COOKIE['login'];
    $password = $_COOKIE['password'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>
<form action="validation.php" method="POST">
    <label for="login">Login:</label>
    <input type="text" id="login" name="login" value="<?php echo htmlspecialchars($login); ?>" required>
    <br><br>

    <label for="password">Mot de passe:</label>
    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required>
    <br><br>

    <label for="remember">
        <input type="checkbox" id="remember" name="remember"> Se souvenir de moi
    </label>
    <br><br>

    <button type="submit">Se connecter</button>
</form>

</body>
</html>

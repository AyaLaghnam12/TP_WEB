<?php

setcookie('pommes', 0, time() + 86400, "/");
setcookie('poires', 0, time() + 86400, "/");
setcookie('peches', 0, time() + 86400, "/");
setcookie('bananes', 0, time() + 86400, "/");


header('Location: cookie_ajout.php');
exit();
?>
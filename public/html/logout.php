<?php
session_start();

if (session_status() == PHP_SESSION_ACTIVE) {
  session_destroy();
  $message = "Vous êtes déconnecté(e) !";
  $succes = true;
} else {
  $message = "Érreur coté serveur";
  $succes = false;
  error_log("Error while logging out: ", 1, "../../app/logs/errors_logs.log");
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <title>Page de déconnexion</title>
</head>

<body>
  <p class="text-center"><?= $message ?></p>
</body>

</html>

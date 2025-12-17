<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header('Location: /html/messages/dashboard.php');
  exit;
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="./assets/images/logo.png" type="image/x-icon" />
  <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <title>Bavardages</title>
</head>

<body>

  <?php include "./html/components/header.php" ?>

  <main x="background-image: url('./assets/images/background.jpg'); background-size: cover;width: min(100dvw, 100vw); height: min(100dvw, 100vw);">
    <div>
      <h3 class="welcome-text">Bienvenue sur Bavardages!</h3>
      <h3 class="welcome-text">Bavardez avec vos amis partout !</h3>
    </div>
    <a href="./html/signup.php" class="signup-btn">
      <button class="blue-btn">S'inscrire</button>
    </a>
  </main>

  <?php include "./html/components/footer.php" ?>

  <script src="./"></script>
</body>

</html>

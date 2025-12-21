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
  <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <title>Bavardages</title>
</head>

<body>

  <?php include "./html/components/header.php" ?>

  <main class="d-flex flex-column justify-content-center align-items-center" style="background-image: url('./assets/images/background.jpg'); background-size: cover;width: min(100dvw, 100vw); height: min(100dvw, 100vw);">
    <div class="text-center text-white fs-3">
      <h3>Bienvenue sur Bavardages!</h3>
      <h3>Bavardez avec vos amis partout !</h3>
    </div>
    <a href="./html/signup.php" class="position-relative" style="bottom: -65%;">
      <button class="btn btn-outline-primary p-2 my-2 mx-auto fs-2">S'inscrire</button>
    </a>
  </main>

  <?php include "./html/components/footer.php" ?>
  <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

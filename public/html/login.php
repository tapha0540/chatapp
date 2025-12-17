<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $phoneNumber = htmlspecialchars(str_replace(' ', '', $_POST['tel'] ?? ""));
  $password = htmlspecialchars(trim($_POST['password'] ?? ""));
  if (
    !$password ||
    !$phoneNumber
  ) {
    $message = "Tous les champs sont obligatoires !";
    $success = false;
  } else {
    $logFilePath = "/data/data/com.termux/files/home/website/WathTane/app/logs/errors_logs.log";
    try {
      require __DIR__ . "/../../app/config/database.php";
      $sql = "SELECT id, first_name, last_name, password from users WHERE phone = ?";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$phoneNumber]);
      $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
      if (count($result) > 0) {
        // verfication du mot de passe
        $user = $result[0];
        $passwordHash = $user['password'] ?? "";
        if (password_verify($password, $passwordHash)) {
          $duration = 60 * 24 * 60 * 60;

          session_set_cookie_params([
            'lifetime' => $duration,
            'path'     => '/',
            'secure'   => true,   // true si HTTPS
            'httponly' => true,
            'samesite' => 'Lax'
          ]);
          session_start();
          $userId = $user['id'];
          $firstName = $user['first_name'];
          $lastName = $user['last_name'];
          if ($userId && $firstName && $lastName) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name'] = $lastName;
            $_SESSION['tel'] = $phoneNumber;
            $message = "Vous êtes connecté(e) !";
            $success = true;
            echo "<script>
                   setTimeout(() => {
                    window.location.href = 'messages/dashboard.php';} , 2300);
                 </script>";
          } else {
            error_log('Error user_id or firstName or lastName is null', 1, $logFilePath);
            $message = "Connexion réussie mais il y a eu une erreur coté serveur !";
            $success = false;
          }
        } else {
          $message = "mot de passe incorrect !";
          $success = false;
        }
      } else {
        $message = "Numéro de téléphone introuvable !";
        $success = false;
      }
    } catch (Exception $e) {

      error_log("Error while logging in : " . $e->getMessage(), 1, $logFilePath);
      $message = "Erreur coté serveur";
      $success = false;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <title>Page de connexion</title>
</head>

<body>

  <?php include "./components/header.php" ?>

  <main class="container p-3">
    <form class="px-4" method="post" action="login.php">
      <div class="form-group my-3">
        <label for="tel" class="py-1">Numéro de téléphone</label>
        <input type="tel" name="tel" id="tel" class="form-control" placeholder="+221 7X XXX XX XX" minlength="9" required />
      </div>
      <div class="form-group">
        <label for="password" class="py-1">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" aria-describedby="emailHelp" placeholder="XXXX" minlength="4" required>
        <small id="emailHelp" class="form-text text-muted">Vos données seront privées.</small>
      </div>
      <div class="form-group">
        <label for="confirm-password" class="py-1">Confirmation</label>
        <input type="password" class="form-control" name="confirm-password" id="confirm-password" placeholder="****" required minlength="4">
      </div>
      <?php if (isset($message)): ?>
        <p class="text-center <?= $success ? 'text-success'  : 'text-danger' ?>"><?= $message ?></p>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary mt-3">Se connecter</button>
    </form>
  </main>
  <?php include "./components/footer.php" ?>

  <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

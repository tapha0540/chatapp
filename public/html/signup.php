<?php
session_start();
if (isset($_SESSION['user_id'])) {
  header('Location: messages/dashboard.php');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $firstName = htmlspecialchars(trim($_POST['first-name'] ?? ""));
  $lastName = htmlspecialchars(trim($_POST['last-name'] ?? ""));
  $password = htmlspecialchars(trim($_POST['password'] ?? ""));
  $passwordConfirm = htmlspecialchars(trim($_POST['confirm-password'] ?? ""));
  $phoneNumber = htmlspecialchars(str_replace(' ', '', $_POST['tel'] ?? ""));

  if (
    !$firstName ||
    !$lastName ||
    !$password ||
    !$phoneNumber

  ) {
    $message = "Erreur tous les champs sont obligatoires !";
    $success = false;
  } else if ($password !== $passwordConfirm) {
    $message = "Les deux mot de passes ne correspondent pas !";
    $success = false;
  } else {
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    try {
      require __DIR__ . "/../../app//config/database.php";
      $sql = "INSERT INTO users (first_name, last_name, password, phone, status) VALUES (?, ?, ?, ?, ?)";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$firstName, $lastName, $passwordHash, $phoneNumber, "online"]);
      $message = "Compte créé avec success";
      $success = true;
      echo "<script>
             setTimeout(() => {
                window.location.href = 'login.php';
              }, 2300);
            </script>";
    } catch (Exception $e) {
      $logFilePath = "/data/data/com.termux/files/home/website/WathTane/app/logs/errors_logs.log";
      error_log("Error while signing up: " . $e->getMessage(), 1, $logFilePath);
      $message = "Erreur serveur";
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
  <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <title>Page de d'inscription</title>
</head>

<body>

  <?php include "./components/header.php" ?>

  <main class="container p-3">
    <form class="px-4" method="post" action="signup.php">
      <div class="row">
        <div class="col">
          <input type="text" class="form-control" placeholder="Prénom" name="first-name" required>
        </div>
        <div class="col">
          <input type="text" class="form-control" placeholder="Nom" name="last-name" required>
        </div>
      </div>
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
      <div class="form-check mx-auto justify-content-center mt-3">
        <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
        <label class="form-check-label" for="exampleCheck1">Accepter nos termes et conditions</label>
      </div>
      <?php if (isset($message)): ?>
        <p class="text-center <?= $success ? 'text-success'  : 'text-danger' ?>"><?= $message ?></p>
      <?php endif; ?>
      <button type="submit" class="btn btn-primary mt-3">Créer votre Compte</button>
    </form>
  </main>

  <?php include "./components/footer.php" ?>

  <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

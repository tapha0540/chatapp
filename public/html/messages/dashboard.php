<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php');
  exit;
}
$userId = $_SESSION['user_id'] ?? "";
$firstName = $_SESSION['first_name'] ?? "";
$lastName = $_SESSION['last_name'] ?? "";
$phoneNumber = $_SESSION['tel'] ?? "";
$logFilePath = "../../../app/logs/errors_logs.log";
// for search 
// import pdo
include "../../../app/config/database.php";
if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['search'])) {
  try {
    $userQuery = htmlspecialchars(trim($_GET['search'] ?? ""));
    $sql = "
    SELECT id, first_name, last_name, phone, status
    FROM users
    WHERE
        id != :user_id AND (
        first_name LIKE CONCAT('%', :q, '%')
        OR last_name LIKE CONCAT('%', :q, '%')
        OR phone LIKE CONCAT('%', :q, '%')
      )
    ORDER BY first_name, last_name
    LIMIT 20;
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["user_id" => $userId, "q" => $userQuery]);
    $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    error_log("Erreur while searching users: " . $e->getMessage(),  0, $logFilePath);
    $searchError = "Erreur cote serveur";
  }
}
// add conversation to database
if ($_SERVER['REQUEST_METHOD'] == "POST") {
  try {
    $user2Id = $_POST['user2_id'];
    $sql = "
    INSERT INTO
    conversations(user1_id, user2_id)
    VALUES (?, ?)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([max($userId, $user2Id), min($userId, $user2Id)]);
  } catch (Exception $e) {
    error_log("Error while adding a conversations to the database: " . $e->getMessage(), 1, $logFilePath);
    $insertConversationError = "Erreur coté serveur !";
  }
}
// user's conversations
try {
  $sql = "SELECT 
    u.id,
    u.first_name,
    u.last_name,
    u.phone,
    u.status
    FROM conversations c
      JOIN users u
        ON (u.id = c.user1_id AND c.user2_id = :user_id)
          OR (u.id = c.user2_id AND c.user1_id = :user_id)";

  $stmt = $pdo->prepare($sql);
  $stmt->execute(["user_id" => $userId]);
  $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  $error = "Erreur coté serveur";
  error_log("Error while fetching contacts from database: " . $e->getMessage(), 1, $logFilePath);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon" />
  <link rel="stylesheet" href="../../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <title>Dashboard</title>
</head>

<body>

  <?php include "../components/header.php" ?>

  <main>
    <h3 class="text-center text-primary pt-2 m-2"><?= "Bienvenue $firstName $lastName" ?></h3>
    <section>
      <form class="d-flex px-3 mt-3" method="get" action="dashboard.php" role="search">
        <input type="search" name="search" id="search" placeholder="Rechercher un contact" class="form-control me-5 py-1" style="font-size: larger;" required aria-label="Search" />
        <button type="submit" class="btn btn-outline-primary">Rechercher</button>
      </form>
      <?php if (isset($searchResults)): ?>
        <?php if (count($searchResults) > 0): ?>
          <div class="container my-3 d-flex flex-column row-gap-2">
            <a class="btn btn-outline-primary mx-5" type="button" data-bs-toggle="collapse" data-bs-target="#result-collapse">
              Afficher le resultat
            </a>
            <div class="collapse" id="result-collapse">
              <div class="d-flex flex-column row-gap-3 px-5">
                <?php foreach ($searchResults as $user): ?>
                  <form method="post" action="dashboard.php" class="form-inline card d-flex flex-row align-items-center p-2 mx-3 border-primary shadom-lg" style="box-shadow: 0 0 10px #ededed;">
                    <div class="col">
                      <h3 class="text-primary text-left">
                        <?= htmlspecialchars($user['first_name']) ?>
                      </h3>
                      <small class="text-left text-secondary">
                        <?= htmlspecialchars($user['phone']) ?>
                      </small>
                    </div>
                    <input type="hidden" name="user2_id" value="<?= (int)$user['id'] ?>">
                    <button type="submit" class="btn btn-outline-primary my-3">
                      + Ajouter
                    </button>
                  </form>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php else: ?>
          <h3 class="text-center text-warning text-bold my-3">Pas de résultat pour "<?= $_GET['search'] ?>"</h3>
        <?php endif; ?>
      <?php endif; ?>
    </section>
    <section class="mt-4">
      <h2 class="ms-3">Contacts</h2>
      <?php if (isset($users) && count($users) > 0): ?>
        <div class="container d-flex flex-column row-gap-2">
          <?php foreach ($users as $user): ?>
            <form action="private_chat.php" method="post" class="d-flex $arrayName = array('' => , );" style="width: 100vw;">
              <button type="submit" class="btn btn-outline-primary d-flex flex-row justify-content-between mx-5 rounded-4 border-primary" style="width: 80%; box-shadow: 0 0 10px #ededed;">
                <div class="d-flex flex-column row-gap-1 p-2 mx-1">
                  <h4><?= htmlspecialchars($user['first_name']) ?> <?= htmlspecialchars($user['last_name']) ?></h4>
                  <small><?= htmlspecialchars($user['phone']) ?></small>
                </div>
                <div class="d-flex align-self-center mx-2" style="background-color: transparent; width: 40px; height: 40px; border-radius: 50%;border: 5px solid green;"></div>
                <input class="d-none" type="hidden" name="user_id" value="<?= htmlspecialchars($userId) ?>" />
                <input class="d-none" type="hidden" name="contact_id" value="<?= htmlspecialchars($user['id']) ?>" />
              </button>
            </form>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <h4 class="text-center mt-5 text-primary">Vous n'avez pas de conversations.</h4>
        <?php if (isset($error)): ?>
          <h2 class="text-center text-danger"><?= $error ?></h2>
        <?php endif; ?>
      <?php endif; ?>
    </section>
  </main>

  <?php include "../components/footer.php" ?>

  <script src="../../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: /html/login.php');
  exit;
}

$userId = $_SESSION['user_id'];
$recipient_id = $_POST['contact_id'] ?? null;

require __DIR__ . "/../../../app/config/database.php";

/* =========================
   FETCH MESSAGES
========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST" && $recipient_id) {
  try {
    $sql = "
      SELECT *
    FROM messages
    WHERE
        (sender_id = :userA AND recipient_id = :userB)
     OR (sender_id = :userB AND recipient_id = :userA)
    ORDER BY created_at ASC;
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':userA' => $userId,
      ':userB' => $recipient_id
    ]);

    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    $error = "Erreur serveur" . $e->getMessage();
  }
}

/* =========================
   SEND MESSAGE
========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['message'])) {
  try {
    $message = trim($_POST['message']);
    $recipient_id = $_POST['recipient_id'];

    if (!$message || !$recipient_id) {
      throw new Exception("Message ou destinataire manquant");
    }

    // get conversation id
    $sql = "
      SELECT id FROM conversations
      WHERE (user1_id = ? AND user2_id = ?)
         OR (user1_id = ? AND user2_id = ?)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $recipient_id, $recipient_id, $userId]);
    $conversation = $stmt->fetch();

    if (!$conversation) {
      throw new Exception("Conversation inexistante");
    }

    // insert message
    $sql = "
      INSERT INTO messages (sender_id, recipient_id, content)
      VALUES (?, ?, ?)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      $userId,
      $recipient_id,
      $message
    ]);

    //header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
  } catch (Exception $e) {
    $error = "Erreur lors de l'envoi" . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="../../assets/images/logo.png" type="image/x-icon" />
  <link rel="stylesheet" href="../../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <title>Conversation privée</title>

</head>

<body>
  <?php include "../../html/components/header.php"; ?>

  <main class="container mt-3">

    <?php if (!empty($messages)): ?>
      <?php foreach ($messages as $msg): ?>
        <p style="color: <?= $msg['sender_id'] == $userId ? 'green' : 'red' ?>">
          <?= htmlspecialchars($msg['content']) ?>
        </p>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Aucun message</p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
      <p class="text-danger"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="d-flex gap-2 mt-3">
      <input type="text" name="message" class="form-control" placeholder="Message" required>
      <input type="hidden" name="recipient_id" value="<?= htmlspecialchars($recipient_id) ?>">
      <button class="btn btn-success">Envoyer</button>
    </form>

  </main>

  <?php include "../../html/components/footer.php"; ?>
  <script src="../../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: /html/login.php');
  exit;
}

$userId = $_SESSION['user_id'];
$recipient_id = $_GET['contact_id'] ?? null;

require __DIR__ . "/../../../app/config/database.php";
// fetch recipient data 
if ($recipient_id) {
  try {
    $sql = "
      SELECT first_name, last_name, phone, status
      FROM users
      WHERE id = :recipient_id
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      "recipient_id" => $recipient_id
    ]);
    $recipient = $stmt->fetchAll(PDO::FETCH_ASSOC)[0];
    if (!$recipient_id) {
      throw new Exception("recipient variable is null");
    }
  } catch (Exception $e) {
    $error = "Erreur coté serveur";
    error_log("Error while fetching the recipient data: " . $e->getMessage());
  }
}
/* =========================
   FETCH MESSAGES
========================= */
if ($_SERVER['REQUEST_METHOD'] === "GET" && $recipient_id) {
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

    header("Refresh: 0");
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

  <main class="container mt-3 d-flex flex-column row-gap-3">
    <?php if (!empty($recipient)): ?>
      <div class="card border-primary d-flex flex-row justify-content-between align-items-center p-3 m-2 position-fixed z-3">
        <div class="d-flex flex-column row-gap-1 align-items-center me-5">
          <h3><?= htmlspecialchars($recipient['first_name']) ?> <?= htmlspecialchars($recipient['last_name']) ?></h3>
          <small><?= htmlspecialchars($recipient['phone']) ?></small>
        </div>
        <h5 class=" <?= $recipient['status'] === 'online' ? 'text-success' : 'text-secondary' ?>"><?= $recipient['status'] ?></h5>
      </div>
    <?php endif; ?>
    <?php if (!empty($messages)): ?>
      <?php foreach ($messages as $msg): ?>
        <?php $isUserSender = $msg['sender_id'] == $userId ?>
        <div class="card flex-0 p-2 d-flex <?= $isUserSender ? 'border-primary text-center' : 'border-secondary text-center' ?>">
          <div class="<?= $isUserSender ? 'align-self-end text-primary' : 'align-self-start text-success' ?>">
            <h3><?= $msg['content'] ?></h3>
            <small><?= htmlspecialchars($msg['created_at']) ?></small>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Aucun message</p>
    <?php endif; ?>

    <?php if (isset($error)): ?>
      <p class="text-danger"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="d-flex gap-2 my-3">
      <textarea type="text" name="message" class="form-control" placeholder="Message" required></textarea>
      <input type="hidden" name="recipient_id" value="<?= htmlspecialchars($recipient_id) ?>">
      <button class="btn btn-primary">Envoyer</button>
    </form>

  </main>

  <?php include "../../html/components/footer.php"; ?>
  <script src="../../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

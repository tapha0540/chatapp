<?php
$dbHost = "127.0.0.1";
$dbUsername = "root";
$dbPassword = "0540";
$dbName = "chatapp";
$dbPort = 3306;

try {
  $pdo = new PDO(
    "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
    $dbUsername,
    $dbPassword
  );
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log("Error while connect to database: " . $e->getMessage());
  die("Erreur de connexion à la base de données: " . $e->getMessage());
}

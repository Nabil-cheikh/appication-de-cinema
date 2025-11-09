<?php
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
  header('Location: /homepage.php');
  exit;
}

$stmt = $pdo->query('SELECT COUNT(*) AS total_users FROM users');
$totalUsers = $stmt->fetch()['total_users'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Movie Tracker</title>
</head>
<body>
  <h1>Bienvenue sur Movie Tracker</h1>

  <p>
    <a href="/register.php">Créer un compte</a>
    <a href="/login.php">Se connecter</a>
  </p>
  
  <p>Nombre d'utilisateurs : <?= htmlspecialchars($totalUsers)?></p>
</body>
</html>

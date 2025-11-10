<?php
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
  header('Location: /homepage.php');
  exit;
}

$stmt = $pdo->query('SELECT COUNT(*) AS total_users FROM users');
$totalUsers = $stmt->fetch()['total_users'];
?>

<?php
$pageTitle = 'Movie Tracker';
require_once 'includes/head.php';
?>
<body>
  <div class="landing-container">
    <h1 class="landing-title">🎬 Movie Tracker</h1>

    <p class="landing-subtitle">
      Suivez vos films et séries préférés.<br>
      Créez votre watchlist personnalisée.
    </p>

    <div class="landing-actions">
      <a href="/register.php" class="landing-btn landing-btn-primary">Créer un compte</a>
      <a href="/login.php" class="landing-btn landing-btn-secondary">Se connecter</a>
    </div>

    <div class="landing-stats">
      <p>✨ Déjà <strong><?= htmlspecialchars($totalUsers)?></strong> utilisateur<?= $totalUsers > 1 ? 's' : '' ?> inscrit<?= $totalUsers > 1 ? 's' : '' ?></p>
    </div>
  </div>
</body>
</html>

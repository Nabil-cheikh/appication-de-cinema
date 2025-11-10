<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}

require_once __DIR__ . '/tmdb.php';

$id = $_GET['id'];
$type = $_GET['type'];

$id = filter_var($id, FILTER_VALIDATE_INT);
$validType = ['movie', 'tv'];

if (!$id || !in_array($type, $validType)) {
  header('Location: /homepage.php');
  exit;
}

$endpoint = ($type === 'tv') ? "/tv/{$id}" : "/movie/{$id}";
$data = tmdb_request($endpoint);

if ($data === null) {
  header('Location: /homepage.php');
  exit;
}

$titleName = $data['title'] ?? $data['name'] ?? 'Sans titre';
$overview = $data['overview'] ?? 'Aucun synopsis disponible.';
$poster = !empty($data['poster_path']) ? TMDB_IMAGE_BASE . $data['poster_path'] : null;
$releaseDate = $data['release_date'] ?? $data['first_air_date'] ?? 'Date inconnue';

if ($type === 'movie') {
  $runtime = $data['runtime'] ?? null;
} else {
  $numberOfSeasons = $data['number_of_seasons'] ?? 0;
  $numberOfEpisodes = $data['number_of_episodes'] ?? 0;
}
?>

<?php
$pageTitle = htmlspecialchars($titleName) . "- Movie Tracker";
require_once 'includes/head.php';
?>
<body>
  <div class="detail-container">
    <header class="detail-header">
      <h1><?= htmlspecialchars($titleName) ?></h1>
    </header>

    <div class="detail-content">
      <div>
        <?php if ($poster): ?>
          <img src="<?= htmlspecialchars($poster) ?>" alt="<?= htmlspecialchars($titleName) ?>" class="detail-poster">
        <?php endif; ?>
      </div>

      <div class="detail-info">
        <div class="detail-meta">
          <div class="detail-meta-item">
            <span class="detail-meta-label">Date de sortie</span>
            <span class="detail-meta-value"><?= htmlspecialchars($releaseDate) ?></span>
          </div>

          <?php if ($type === 'movie' && $runtime): ?>
            <div class="detail-meta-item">
              <span class="detail-meta-label">Durée</span>
              <span class="detail-meta-value"><?= $runtime ?> min</span>
            </div>
          <?php endif; ?>

          <?php if ($type === 'tv'): ?>
            <div class="detail-meta-item">
              <span class="detail-meta-label">Saisons</span>
              <span class="detail-meta-value"><?= $numberOfSeasons ?></span>
            </div>
            <div class="detail-meta-item">
              <span class="detail-meta-label">Épisodes</span>
              <span class="detail-meta-value"><?= $numberOfEpisodes ?></span>
            </div>
          <?php endif; ?>

          <div class="detail-meta-item">
            <span class="detail-meta-label">Type</span>
            <span class="detail-meta-value"><?= strtoupper($type) ?></span>
          </div>
        </div>

        <div class="detail-section">
          <h2 class="detail-section-title">Synopsis</h2>
          <p><?= htmlspecialchars($overview) ?></p>
        </div>
      </div>
    </div>

    <a href="/homepage.php" class="back-link">← Retour à l'accueil</a>
  </div>
</body>
</html>

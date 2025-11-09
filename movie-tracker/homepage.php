<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}

require_once __DIR__ . '/tmdb.php';

$data = tmdb_request('/trending/all/day');

$items = $data['results'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Movie Tracker</title>
</head>
<body>
  <h1>Films & séries du moment</h1>
  <p>Connecté en tant que <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '')?></strong></p>
  <p><a href="/index.php">← Retour à l'accueil</a></p>

  <?php if (empty($items)): ?>
    <p>Impossible de récupérer les tendances pour le moment.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($items as $item): ?>
        <?php
          $mediaType = $item['media_type'] ?? 'movie';
          $title = $item['title'] ?? $item['name'] ?? 'Sans titre';
          $poster = !empty($item['poster_path']) ? TMDB_IMAGE_BASE . $item['poster_path'] : null;
          $date = $item['release_date'] ?? $item['first_air_date'] ?? null;
        ?>
        <li style="margin-bottom: 12px;">
          <?php if ($poster): ?>
            <img src="<?= htmlspecialchars($poster) ?>" alt="" style="vertical-align: middle; max-height: 120px;">
          <?php endif; ?>
          <strong>[<?= htmlspecialchars(strtoupper($mediaType)) ?>]</strong>
          <?= htmlspecialchars($title) ?>

          <?php if ($date): ?>
            (<?= htmlspecialchars(substr($date, 0, 4)) ?>)
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <p style="font-size: 0.8em; color: #666;">
    Données fournies par TMDB (The Movie Database).
  </p>
</body>
</html>

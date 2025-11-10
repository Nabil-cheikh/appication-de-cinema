<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}

require_once __DIR__ . '/tmdb.php';

// Fonction pour afficher une liste de films/séries
function display_media_list(array $items): void {
  if (empty($items)): ?>
    <p>Aucun résultat trouvé.</p>
  <?php else: ?>
    <ul class="movie-list">
      <?php foreach ($items as $item): ?>
        <?php
          $mediaType = $item['media_type'] ?? 'movie';
          $title = $item['title'] ?? $item['name'] ?? 'Sans titre';
          $poster = !empty($item['poster_path']) ? TMDB_IMAGE_BASE . $item['poster_path'] : null;
          $date = $item['release_date'] ?? $item['first_air_date'] ?? null;
          $tmdbId = $item['id'];
          $detailUrl = '/detail.php?id=' . urlencode($tmdbId) . '&type=' . urlencode($mediaType);
        ?>
        <li class="movie-item">
          <a href="<?= htmlspecialchars($detailUrl) ?>" class="movie-link">
            <?php if ($poster): ?>
              <img src="<?= htmlspecialchars($poster) ?>" alt="" class="movie-poster">
            <?php endif; ?>
            <div class="movie-info">
              <span class="movie-type">[<?= htmlspecialchars(strtoupper($mediaType)) ?>]</span>
              <h3 class="movie-title"><?= htmlspecialchars($title) ?></h3>

              <?php if ($date): ?>
                <p class="movie-date">(<?= htmlspecialchars(substr($date, 0, 4)) ?>)</p>
              <?php endif; ?>
            </div>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif;
}

// Logique de récupération des données
if (!empty($_GET['search'])) {
  $searchQuery = trim($_GET['search']);
  $data = tmdb_request('/search/multi', ['query' => $searchQuery]);
  $items = $data['results'] ?? [];
  $grosTitre = 'Résultats pour "' . htmlspecialchars($searchQuery) . '"';
} else {
  $data = tmdb_request('/trending/all/day');
  $items = $data['results'] ?? [];
  $grosTitre = 'Films & séries du moment';
}
?>

<?php
$pageTitle = 'Accueil - Movie Tracker';
require_once 'includes/head.php';
?>
<body>
  <div class="container">
    <header class="header">
      <div>
        <h1 class="page-title"><?= $grosTitre ?></h1>
      </div>
      <div>
        <p class="user-info">Connecté en tant que <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '')?></strong></p>
        <form method="post" action="/logout.php">
          <button type="submit" class="btn btn-primary">Se déconnecter</button>
        </form>
      </div>
    </header>

    <form method="get" action="/homepage.php" class="search-form">
      <div class="form-group">
        <label for="search" class="form-label">Retrouver une série ou film:</label>
        <input type="text" id="search" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" class="form-input" placeholder="Rechercher...">
      </div>
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <?php display_media_list($items); ?>

    <footer class="footer">
      <p>Données fournies par TMDB (The Movie Database).</p>
    </footer>
  </div>
</body>
</html>

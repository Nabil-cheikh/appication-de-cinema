<?php
$configFile = __DIR__ . '/config/secrets.php';

if (!file_exists($configFile)) {
  die('Fichier config/secrets.php manquant. Copiez config/secrets.example.php et renseignez votre TMDB_API_KEY');
}

$config = require $configFile;

const TMDB_BASE_URL = 'https://api.themoviedb.org/3';
const TMDB_IMAGE_BASE = 'https://image.tmdb.org/t/p/w200';

function tmdb_request(string $endpoint, array $params = []): ?array {
  global $config;

  $params['api_key'] = $config['tmdb_api_key'];
  $params['language'] = 'fr-FR';

  $url = TMDB_BASE_URL . $endpoint . '?' . http_build_query($params);

  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
  ]);

  $response = curl_exec($ch);
  if ($response === false) {
    curl_close($ch);
    return null;
  }

  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  return $status === 200 ? json_decode($response, true) : null;
}


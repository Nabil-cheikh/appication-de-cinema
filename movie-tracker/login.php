<?php
require_once __DIR__ . '/db.php';

if (isset($_SESSION['user_id'])) {
  header('Location: /index.php');
  exit;
}

$errors = [];
$success = false;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Adresse email invalide.";
  }

  if ($password === '') {
    $errors[] = "Le mot de passe est obligatoire.";
  }

  if (empty($errors)) {
    // Récupère l'utilisateur par email
    $stmt = $pdo->prepare(
      'SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
      $errors[] = "Utilisateur ou mot de passe incorrect.";
    } else {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];

      $success = true;

      header('Location: /index.php');
      exit;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - Movie Tracker</title>
</head>
<body>
  <h1>Connexion</h1>

  <?php if (!empty($errors)): ?>
    <div style="color: red;">
      <ul>
        <?php foreach($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <div>
      <label for="email">Email: </label><br>
      <input type="text" id="email" name="email"
        value="<?= htmlspecialchars($email) ?>" required>
    </div>

    <div>
      <label for="password">Mot de passe: </label><br>
      <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Se connecter</button>
  </form>

  <p>
    <a href="/index.php">← Retour à l'accueil</a>
  </p>
</body>
</html>

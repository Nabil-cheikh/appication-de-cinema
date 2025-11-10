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

<?php
$pageTitle = 'Connexion - Movie Tracker';
require_once 'includes/head.php';
?>

<body>
  <div class="auth-container">
    <div class="auth-box">
      <h1 class="auth-title">Connexion</h1>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <ul>
            <?php foreach($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="/login.php" class="auth-form">
        <div class="auth-form-group">
          <label for="email" class="auth-form-label">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
            class="auth-form-input"
            placeholder="votre@email.com"
            required>
        </div>

        <div class="auth-form-group">
          <label for="password" class="auth-form-label">Mot de passe</label>
          <input
            type="password"
            id="password"
            name="password"
            class="auth-form-input"
            placeholder="••••••••"
            required>
        </div>

        <button type="submit" class="auth-submit">Se connecter</button>
      </form>

      <div class="auth-links">
        <p>Pas encore de compte ? <a href="/register.php">Créer un compte</a></p>
        <p><a href="/index.php">← Retour à l'accueil</a></p>
      </div>
    </div>
  </div>
</body>
</html>

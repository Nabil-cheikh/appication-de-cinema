<?php
require_once __DIR__ . '/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $password_confirm = $_POST['password_confirm'] ?? '';

  // Validations basiques
  if ($name === '') {
    $errors[] = "Le nom est obligatoire.";
  }

  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Adresse email invalide.";
  }

  if ($password === '') {
    $errors[] = "Le mot de passe est obligatoire.";
  }

  if ($password !== $password_confirm) {
    $errors[] = "Les mots de passe ne correspondent pas.";
  }

  if (empty($errors)) {
    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
      $errors[] = "Un compte existe déjà avec cet email.";
    } else {
      // Créer l'utilisateur
      $hash = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)'
      );
      $stmt->execute([$name, $email, $hash]);

      $success = true;
    }
  }
}
?>

<?php
$pageTitle = 'Inscription - Movie Tracker';
require_once 'includes/head.php';
?>
<body>
  <div class="auth-container">
    <div class="auth-box">
      <h1 class="auth-title">Inscription</h1>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <ul>
            <?php foreach($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <p><strong>Compte créé avec succès ! 🎉</strong></p>
          <p>Vous pouvez maintenant vous <a href="/login.php">connecter</a>.</p>
        </div>
        <div class="auth-links">
          <p><a href="/index.php">← Retour à l'accueil</a></p>
        </div>
      <?php else: ?>
        <form method="post" action="/register.php" class="auth-form">
          <div class="auth-form-group">
            <label for="name" class="auth-form-label">Nom</label>
            <input
              type="text"
              id="name"
              name="name"
              value="<?= htmlspecialchars($name ?? '') ?>"
              class="auth-form-input"
              placeholder="Votre nom"
              required>
          </div>

          <div class="auth-form-group">
            <label for="email" class="auth-form-label">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              value="<?= htmlspecialchars($email ?? '') ?>"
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

          <div class="auth-form-group">
            <label for="password_confirm" class="auth-form-label">Confirmer le mot de passe</label>
            <input
              type="password"
              id="password_confirm"
              name="password_confirm"
              class="auth-form-input"
              placeholder="••••••••"
              required>
          </div>

          <button type="submit" class="auth-submit">Créer mon compte</button>
        </form>

        <div class="auth-links">
          <p>Déjà un compte ? <a href="/login.php">Se connecter</a></p>
          <p><a href="/index.php">← Retour à l'accueil</a></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

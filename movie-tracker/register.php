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
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Movie Tracker</title>
</head>
<body>
  <h1>Inscription</h1>

  <?php if (!empty($errors)): ?>
    <div style="color: red;">
      <ul>
        <?php foreach($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <p style="color: green;">
      Compte créé avec succès 🎉
      <a href="/index.php">Retour à l'accueil</a>
    </p>
  <?php else: ?>
    <form method="post" action="register.php">
      <div>
        <label for="name">Nom :</label><br>
        <input type="text" id="name" name="name"
          value="<?= htmlspecialchars($name ?? '') ?>" required>
      </div>

      <div>
        <label for="email">Email :</label><br>
        <input type="text" id="email" name="email"
          value="<?= htmlspecialchars($email ?? '') ?>" required>
      </div>

      <div>
        <label for="password">Mot de passe :</label><br>
        <input type="password" id="password" name="password" required>
      </div>

      <div>
        <label for="password_confirm">Confirmer le mot de passe :</label><br>
        <input type="password" id="password_confirm" name="password_confirm" required>
      </div>

      <button type="submit">Créer mon compte</button>
    </form>
  <?php endif; ?>

  <p>
    <a href="/index.php">← Retour à l'accueil</a>
  </p>
</body>
</html>

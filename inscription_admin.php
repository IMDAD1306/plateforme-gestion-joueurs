<?php
session_start();
require_once 'bdd.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validation simple
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit faire au moins 6 caractères.";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT ID FROM admin WHERE Email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Cet email est déjà utilisé.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin (Email, Mot_passe, statut) VALUES (?, ?, 'en_attente')");
            $stmt->execute([$email, $password_hash]);
            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription Admin</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background: white;
      padding: 30px 40px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
      width: 320px;
    }
    .logo {
  display: block;
  height: 30px; /* ✅ taille réduite */
  margin: 0 auto 20px;
  object-fit: contain;
}

    h2 {
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #555;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 15px;
      border: 1.8px solid #ccc;
      border-radius: 5px;
      font-size: 15px;
      transition: border-color 0.3s;
    }
    input[type="email"]:focus,
    input[type="password"]:focus {
      border-color: #007BFF;
      outline: none;
    }
    button {
      width: 100%;
      background: #1b666d;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s;
    }
    button:hover {
      background: #1b666d;
    }
    .errors {
      background: #ffe6e6;
      color: #b00020;
      border: 1px solid #b00020;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
    }
    .success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      text-align: center;
    }
    .link-login {
      margin-top: 15px;
      text-align: center;
    }
    .link-login a {
      color: #009dffff;
      text-decoration: none;
    }
    .link-login a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <!-- Logo ajouté -->
    <img src="https://divrsitee.fr/wp-content/uploads/2021/12/Charbon-et-Bleu-Aqua-Carre-Ordinateur-Logo-e1639927151563.png"
         alt="Logo"
         class="logo">

    <h2>Inscription Admin</h2>

    <?php if ($errors): ?>
      <div class="errors">
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success">
        Inscription réussie !<br>
        Votre compte est en attente de validation par le super admin.
      </div>
    <?php else: ?>
      <form method="post" action="">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required placeholder="exemple@domaine.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required placeholder="Au moins 6 caractères">

        <label for="password_confirm">Confirmez mot de passe :</label>
        <input type="password" id="password_confirm" name="password_confirm" required placeholder="Confirmez le mot de passe">

        <button type="submit">S’inscrire</button>
      </form>
    <?php endif; ?>

    <div class="link-login">
      <a href="index.php">Déjà un compte ? Connectez-vous</a>
    </div>
  </div>
</body>
</html>

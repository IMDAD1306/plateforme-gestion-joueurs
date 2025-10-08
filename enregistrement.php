<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Formulaire d'inscription - DIVRSITEE</title>
  <link rel="stylesheet" href="style.css"> 
</head>
<body>
  <?php require_once 'en_tete.php'; ?>
  <?php
session_start();
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Pour ne pas réafficher le message à chaque chargement
}
?>


  

  <div class="container">
    <h1>Formulaire d'Inscription - Expérience Immersive en Réalité Virtuelle</h1>
    <p>
      Bienvenue sur notre page d'inscription pour notre expérience immersive en réalité virtuelle.
      Cette simulation unique vous permettra de vivre et de ressentir les discriminations quotidiennes
      auxquelles sont confrontées les personnes victimes de racisme, les immigrés, et d'autres groupes marginalisés.
    </p>
    <?php if (!empty($message)): ?>
  <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
    <?= htmlspecialchars($message) ?>
  </div>
<?php endif; ?>


    <form action="traitement_enregistrement.php" method="POST">

      <div class="section-title">Informations Personnelles</div>

      <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" required>
      </div>

      <div class="form-group">
        <label>Prénom</label>
        <input type="text" name="prenom" required>
      </div>

      <div class="form-group">
        <label>Adresse e-mail</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Serious game testé</label>
        <input type="text" name="serious_game" required>
      </div>

      <div class="form-group">
        <label>Date (optionnelle)</label>
        <input type="date" name="date_inscription">
      </div>

      <div class="form-group">
        <button type="submit">S'inscrire</button>
      </div>

    </form>
  </div>
</body>
</html>

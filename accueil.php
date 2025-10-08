<?php
session_start();

if (!isset($_SESSION['admin']) && !isset($_SESSION['super_admin'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Accueil</title>
  <link rel="stylesheet" href="style_accueil.css">
</head>
<body>
  <?php require_once 'en_tete.php'; ?>
  <?php
$role = null;
$imageRole = null;

if (isset($_SESSION['super_admin'])) {
    $role = "Super Admin";
    $imageRole = "https://cdn-icons-png.flaticon.com/512/456/456212.png";
} elseif (isset($_SESSION['admin'])) {
    $role = "Admin";
    $imageRole = "https://cdn-icons-png.flaticon.com/512/2206/2206368.png";
}
?>

<?php if ($role && $imageRole): ?>
  <div style="display: flex; align-items: center; gap: 8px; margin-left: 20px; margin-top: 10px;">
    <img src="<?= $imageRole ?>" alt="<?= $role ?>" style="width: 30px; height: 30px;">
    <span style="font-weight: bold; color: #333;"><?= $role ?></span>
  </div>
<?php endif; ?>


  <main>
    <div class="accueil-gauche">
      <h1>BIENVENUE</h1>
      <p>Bienvenue sur votre page d’accueil. Utilisez les options ci-dessous pour enregistrer un nouvel utilisateur ou administrer les comptes existants.</p>
      <h2>Que souhaitez-vous ?</h2>

      <div class="boutons">
        <a href="enregistrement.php" class="btn">Ajouter un joueur</a>
        <a href="Admin.php" class="btn">Gérer les joueurs </a>
      </div>
    </div>

    <div class="accueil-droite">
      <img src="https://techbriefly.com/wp-content/uploads/2024/07/d4359f56-838b-4b92-bede-916a6e6d7680.jpg" alt="Image description" />
      
    </div>
  </main>
</body>
</html>

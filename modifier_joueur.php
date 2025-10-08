<?php
session_start();
require_once 'bdd.php';

if (!isset($_GET['id_joueur']) && !isset($_POST['id_joueur'])) {
    die("ID du joueur manquant.");
}

$id_joueur = isset($_GET['id_joueur']) ? intval($_GET['id_joueur']) : intval($_POST['id_joueur']);

$errors = [];
$message = '';

// Traitement du formulaire après soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et nettoyer les données du formulaire
    $nom = trim($_POST['Nom'] ?? '');
    $prenom = trim($_POST['Prenom'] ?? '');
    $email = trim($_POST['Adresse_email'] ?? '');
    $serious_game = trim($_POST['Serious_game'] ?? '');

    // Validation simple
    if ($nom === '') $errors[] = "Le nom est obligatoire.";
    if ($prenom === '') $errors[] = "Le prénom est obligatoire.";
    if ($email === '') $errors[] = "L'email est obligatoire.";

    if (empty($errors)) {
        // Mise à jour en base
        $sql = "UPDATE Joueurs SET Nom = ?, Prenom = ?, Adresse_email = ?, Serious_game = ? WHERE ID_joueur = ?";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$nom, $prenom, $email, $serious_game, $id_joueur]);

        if ($result) {
            $_SESSION['message'] = "Le joueur a été modifié avec succès.";
            header("Location: admin.php");
            exit;
        } else {
            $errors[] = "Erreur lors de la mise à jour en base.";
        }
    }
} // <= cette accolade était manquante dans ton code !

// Récupération des données actuelles du joueur (pour affichage dans le formulaire)
$stmt = $pdo->prepare("SELECT * FROM Joueurs WHERE ID_joueur = ?");
$stmt->execute([$id_joueur]);
$joueur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$joueur) {
    die("Joueur non trouvé.");
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le joueur</title>
    <style>
        form {
            max-width: 500px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #aaa;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #fdd835;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .message {
            max-width: 500px;
            margin: 10px auto;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
        }
        .success {
            background-color: #c8e6c9;
            color: #256029;
            border: 1px solid #256029;
        }
        .error {
            background-color: #ffcdd2;
            color: #c62828;
            border: 1px solid #c62828;
        }
    </style>
</head>
<body>

<h1 style="text-align:center;">Modifier le joueur</h1>

<?php if (!empty($errors)): ?>
    <div class="message error">
        <ul>
            <?php foreach($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif (!empty($message)): ?>
    <div class="message success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="modifier_joueur.php">
    <input type="hidden" name="id_joueur" value="<?= htmlspecialchars($joueur['ID_joueur']) ?>">

    <label for="Nom">Nom :</label>
    <input type="text" id="Nom" name="Nom" value="<?= htmlspecialchars($_POST['Nom'] ?? $joueur['Nom']) ?>" required>

    <label for="Prenom">Prénom :</label>
    <input type="text" id="Prenom" name="Prenom" value="<?= htmlspecialchars($_POST['Prenom'] ?? $joueur['Prenom']) ?>" required>

    <label for="Adresse_email">Adresse Email :</label>
    <input type="email" id="Adresse_email" name="Adresse_email" value="<?= htmlspecialchars($_POST['Adresse_email'] ?? $joueur['Adresse_email']) ?>" required>

    <label for="Serious_game">Serious Game :</label>
    <input type="text" id="Serious_game" name="Serious_game" value="<?= htmlspecialchars($_POST['Serious_game'] ?? $joueur['Serious_game']) ?>">

    <button type="submit">Enregistrer les modifications</button>
</form>

</body>
</html>

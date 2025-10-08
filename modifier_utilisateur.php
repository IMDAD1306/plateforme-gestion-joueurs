<?php
session_start();
require_once 'bdd.php';

// TODO : Vérifier que l'utilisateur est connecté en super admin

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Affichage formulaire
    if (isset($_GET['role'], $_GET['id'])) {
        $role = $_GET['role'];
        $id = intval($_GET['id']);

        if ($role === 'admin') {
            // Récupérer admin
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE ID = ?");
            $stmt->execute([$id]);
            $admin = $stmt->fetch();

            if (!$admin) {
                die("Admin non trouvé.");
            }
        } elseif ($role === 'joueur') {
            // Récupérer joueur
            $stmt = $pdo->prepare("SELECT * FROM Joueurs WHERE ID_joueur = ?");
            $stmt->execute([$id]);
            $joueur = $stmt->fetch();

            if (!$joueur) {
                die("Joueur non trouvé.");
            }
        } else {
            die("Rôle invalide.");
        }
    } else {
        die("Données manquantes.");
    }
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <title>Modifier <?= htmlspecialchars($role) ?></title>
        
    <style>
  * {
    box-sizing: border-box;
  }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 20px;
  }

  .container {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }

  h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
  }

  label {
    display: block;
    margin-bottom: 6px;
    color: #34495e;
    font-weight: 500;
  }

  input, select {
    width: 100%;
    max-width: 100%;
    padding: 10px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    background-color: #fdfdfd;
    transition: border-color 0.2s;
  }

  input:focus, select:focus {
    border-color: #3498db;
    outline: none;
    background-color: #fff;
  }

  button {
    display: block;
    width: 100%;
    padding: 12px;
    background-color: #2ecc71;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.2s;
  }

  button:hover {
    background-color: #27ae60;
  }

  a {
    display: block;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
    color: #2980b9;
  }

  a:hover {
    text-decoration: underline;
  }

  @media (max-width: 600px) {
    .container {
      padding: 20px 15px;
    }

    input, select, button {
      font-size: 14px;
    }

    h1 {
      font-size: 1.4rem;
    }
  }
</style>

    </head>
    <body>
    <div class="container">
        <h1>Modifier <?= htmlspecialchars($role) ?></h1>
        <form method="post" action="modifier_utilisateur.php">
            <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <?php if ($role === 'admin'): ?>
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($admin['Email']) ?>">

                <label for="mot_passe">Mot de passe (laisser vide pour ne pas modifier) :</label>
                <input type="password" id="mot_passe" name="mot_passe" placeholder="Nouveau mot de passe">

                <label for="statut">Statut :</label>
                <select id="statut" name="statut" required>
                    <option value="en_attente" <?= $admin['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="valide" <?= $admin['statut'] === 'valide' ? 'selected' : '' ?>>Validé</option>
                    <option value="refuse" <?= $admin['statut'] === 'refuse' ? 'selected' : '' ?>>Refusé</option>
                </select>

            <?php elseif ($role === 'joueur'): ?>
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($joueur['Nom']) ?>">

                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom" required value="<?= htmlspecialchars($joueur['Prenom']) ?>">

                <label for="email">Adresse Email :</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($joueur['Adresse_email']) ?>">

                <label for="serious_game">Serious Game :</label>
                <input type="text" id="serious_game" name="serious_game" value="<?= htmlspecialchars($joueur['Serious_game']) ?>">
            <?php endif; ?>

            <button type="submit">Enregistrer</button>
        </form>
        <p><a href="super_admin.php">Retour à la liste</a></p>
    </div>
    </body>
    </html>

    <?php
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Traitement modification
    if (isset($_POST['role'], $_POST['id'])) {
        $role = $_POST['role'];
        $id = intval($_POST['id']);

        if ($role === 'admin') {
            if (!isset($_POST['email'], $_POST['statut'])) {
                die("Données manquantes.");
            }
            $email = trim($_POST['email']);
            $statut = $_POST['statut'];
            $mot_passe = $_POST['mot_passe'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                die("Email invalide.");
            }
            if (!in_array($statut, ['en_attente', 'valide', 'refuse'])) {
                die("Statut invalide.");
            }

            if ($mot_passe !== '') {
                // Mise à jour avec nouveau mot de passe (hash)
                $hash = password_hash($mot_passe, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admin SET Email = ?, Mot_passe = ?, statut = ? WHERE ID = ?");
                $stmt->execute([$email, $hash, $statut, $id]);
            } else {
                // Mise à jour sans changer mot de passe
                $stmt = $pdo->prepare("UPDATE admin SET Email = ?, statut = ? WHERE ID = ?");
                $stmt->execute([$email, $statut, $id]);
            }

            header("Location: super_admin.php?message=admin_modifie");
            exit;

        } elseif ($role === 'joueur') {
            if (!isset($_POST['nom'], $_POST['prenom'])) {
                die("Données manquantes.");
            }
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email'] ?? '');
            $serious_game = trim($_POST['serious_game'] ?? '');

            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                die("Email invalide.");
            }

            $stmt = $pdo->prepare("UPDATE Joueurs SET Nom = ?, Prenom = ?, Adresse_email = ?, Serious_game = ? WHERE ID_joueur = ?");
            $stmt->execute([$nom, $prenom, $email, $serious_game, $id]);

            header("Location: super_admin.php?message=joueur_modifie");
            exit;

        } else {
            die("Rôle invalide.");
        }
    } else {
        die("Données manquantes.");
    }
} else {
    die("Méthode HTTP non autorisée.");
}

<?php
// register.php — La page d'inscription (créer un nouveau compte).
require __DIR__ . '/includes/auth.php';

// Déjà connecté ? Alors on n'a rien à faire ici, direction l'accueil.
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/includes/db.php';
$erreur = '';

// Le formulaire a été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['password'] ?? '';

    if ($email === '' || $mdp === '') {
        // Un des deux champs est vide.
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        // On vérifie d'abord que cet e-mail n'est pas déjà pris.
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            // Quelqu'un utilise déjà cet e-mail.
            $erreur = 'Cet e-mail est déjà utilisé.';
        } else {
            // Tout est bon : on chiffre le mot de passe avant de le ranger.
            // Comme ça, même en voyant la base, on ne peut pas lire le vrai mdp.
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
            $stmt->execute([$email, $hash]);

            // On connecte direct la personne après l'inscription (pratique).
            // lastInsertId() = l'id que la base vient de créer pour ce user.
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['email']   = $email;
            header('Location: index.php');
            exit;
        }
    }
}

$titre = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<main class="form-page">
    <h1>Inscription</h1>
    <?php if ($erreur): ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>E-mail
            <input type="email" id="email" name="email" required>
        </label>
        <label>Mot de passe
            <input type="password" name="password" required>
        </label>
        <button type="submit">Créer mon compte</button>
    </form>
    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
</main>
<!-- Même script que la connexion : on retient l'e-mail dans le localStorage -->
<script src="assets/js/login.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

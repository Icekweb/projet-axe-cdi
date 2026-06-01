<?php
// login.php — La page de connexion (se connecter avec son e-mail + mot de passe).
require __DIR__ . '/includes/auth.php';

// Si on est déjà connecté, pas la peine de rester ici : on file à l'accueil.
if (estConnecte()) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/includes/db.php';
$erreur = ''; // ce message s'affichera si la connexion rate

// Est-ce que le formulaire vient d'être envoyé (clic sur "Se connecter") ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');   // trim = on enlève les espaces autour
    $mdp   = $_POST['password'] ?? '';

    // On va chercher dans la base l'utilisateur qui a cet e-mail.
    // Le "?" est un trou rempli par execute() : ça protège contre les injections SQL.
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // password_verify compare le mot de passe tapé avec le mot de passe
    // chiffré stocké en base. On ne stocke jamais le vrai mot de passe en clair.
    if ($user && password_verify($mdp, $user['password'])) {
        // C'est bon : on note dans la session qui est connecté.
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email']   = $user['email'];
        header('Location: index.php'); // et hop, vers l'accueil
        exit;
    } else {
        // Mauvais e-mail ou mauvais mot de passe.
        $erreur = 'E-mail ou mot de passe incorrect.';
    }
}

$titre = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<main class="form-page">
    <h1>Connexion</h1>
    <?php if ($erreur): // on n'affiche le message d'erreur que s'il y en a un ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>E-mail
            <input type="email" id="email" name="email" required>
        </label>
        <label>Mot de passe
            <input type="password" name="password" required>
        </label>
        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
</main>
<!-- Ce petit script garde l'e-mail en mémoire (localStorage) pendant qu'on tape -->
<script src="assets/js/login.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

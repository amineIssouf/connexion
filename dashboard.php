<?php
session_start();

// Si la session n'existe pas, on dégage l'intrus !
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<h1>Bienvenue sur votre espace, <?= htmlspecialchars($_SESSION['user_email']) ?> !</h1>
<p>Ceci est une page protégée.</p>
<a href="logout.php">Se déconnecter</a>
<?php
require_once 'config.php'; // On réutilise le fichier config.php du projet 1

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // On hache le mot de passe avant de l'enregistrer
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->execute([$email, $hashedPassword]);
        echo "Compte créé ! <a href='login.php'>Connectez-vous</a>";
    } catch (PDOException $e) {
        echo "Erreur : Cet email est déjà utilisé.";
    }
}
?>

<form method="POST">
    <h1>Inscription</h1>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button type="submit">S'inscrire</button>
</form>
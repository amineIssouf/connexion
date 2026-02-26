<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // password_verify compare le texte clair avec le hash
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        header('Location: dashboard.php');
        exit;
    } else {
        echo "Identifiants invalides.";
    }
}
?>

<form method="POST">
    <h1>Connexion</h1>
    <input type="email" name="email" required><br>
    <input type="password" name="password" required><br>
    <button type="submit">Se connecter</button>
</form>
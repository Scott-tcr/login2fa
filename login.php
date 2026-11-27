
<?php

session_start();

require_once 'db.php';
require_once 'GoogleAuthenticator.php';

$ga = new PHPGangsta_GoogleAuthenticator();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['code'])) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['pending_user_id']]);
        $user = $stmt->fetch();

        if ($user && $ga->verifyCode($user['2fa_secret'], $_POST['code'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            unset($_SESSION['pending_user_id']);

            header('Location: dashboard.php');
            exit;

        } else {

            $message = 'Verkeerde verificatiecode!';

        }

    } else {

        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['pending_user_id'] = $user['id'];

            $message = 'Voer je Google Authenticator-code in.';

        } else {

            $message = 'Gebruikersnaam of wachtwoord is verkeerd!';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if (isset($_SESSION['pending_user_id'])): ?>

        <form method="POST">

            <label>Google Authenticator-code:</label>
            <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" required>

            <br><br>

            <button type="submit">Verifieer</button>

        </form>

    <?php else: ?>

        <form method="POST">

            <label>Gebruikersnaam:</label>
            <input type="text" name="username" required>

            <br><br>

            <label>Wachtwoord:</label>
            <input type="password" name="password" required>

            <br><br>

            <button type="submit">Login</button>

        </form>

    <?php endif; ?>

    <br>

    <a href="registreren.php">Registreren</a>

</body>
</html>

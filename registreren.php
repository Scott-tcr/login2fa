
<?php

session_start();

require_once 'db.php';
require_once 'GoogleAuthenticator.php';

$ga = new PHPGangsta_GoogleAuthenticator();

$qrCodeUrl = '';
$secret = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $password = password_hash($password, PASSWORD_DEFAULT);

    $secret = $ga->createSecret();

    $stmt = $pdo->prepare("INSERT INTO users (username, password, `2fa_secret`) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $secret]);

    $qrCodeUrl = $ga->getQRCodeGoogleUrl('TCRHELDEN', $secret);

    $message = 'Registratie succesvol!';
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
</head>
<body>

    <h1>Register</h1>

    <form method="POST">
        <label>Gebruikersnaam:</label>
        <input type="text" name="username" required>

        <br><br>

        <label>Wachtwoord:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Registreren</button>
    </form>

    <?php if ($qrCodeUrl): ?>

        <h3><?php echo $message; ?></h3>

        <p>Scan deze QR-code met Google Authenticator:</p>

        <img src="<?php echo htmlspecialchars($qrCodeUrl); ?>" alt="QR-code">

        <p>Sla deze geheime sleutel op:</p>

        <p><?php echo htmlspecialchars($secret); ?></p>

    <?php endif; ?>

    <br>

    <a href="login.php">Login</a>

</body>
</html>

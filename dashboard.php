
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Welkom <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

    <p>Je bent succesvol ingelogd met tweestapsverificatie.</p>

    <a href="uitloggen.php">Uitloggen</a>

</body>
</html>

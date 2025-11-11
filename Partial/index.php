<!-- index.php -->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    if ($username !== '') {
        // Save name in cookie (valid for 1 hour)
        setcookie('username', $username, time() + 3600);
        header('Location: main.php');
        exit;
    } else {
        $error = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-Games Stats</title>
</head>
<body>
    <h2>Welcome to E-Games Statistics</h2>
    <form method="post">
        <label>Your name: </label>
        <input type="text" name="username" value="<?= $_POST['username'] ?? '' ?>">
        <input type="submit" value="Enter">
    </form>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>


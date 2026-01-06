<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + 86400 * 30);
    header("Location: preference.php");
    exit;
}

if (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') {
    echo "<style>body{background:#111;color:#fff;}</style>";
    echo "<style>a{color:#9ecbff;} a:visited{color:#c792ea;}</style>";
}
?>

<form method="post">
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>
    <button type="submit">Save</button>
</form>

<a href="dashboard.php">Back</a>
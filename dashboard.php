<?php
session_start();
echo session_id();
$isLoggedIn=$_SESSION['logged_in'];
if(!$isLoggedIn){
	header("Location:login.php");
}else{
	$message="welcome ".$_SESSION['username'];
}

if (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') {
    echo "<style>body{background:#111;color:#fff;}</style>";
    echo "<style>a{color:#9ecbff;} a:visited{color:#c792ea;}</style>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
</head>
<body>

<h1><?= $message?></h1>

<a href="preference.php">Preferences</a>
<br>
<a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>

</body>
</html>

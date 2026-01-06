<?php
require 'db.php';

try {

    if ($_SERVER['REQUEST_METHOD'] === "POST") {

        $student_id = $_POST['student_id'];
        $password   = $_POST['password'];

        $sql  = "SELECT * FROM students WHERE student_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();

        if ($student) {

            $hashedPassword   = $student['password_hash'];
            $isPasswordValid  = password_verify($password, $hashedPassword);

            if ($isPasswordValid) {
                session_start();
                $_SESSION['logged_in'] = true;
$_SESSION['username'] = $student['full_name'];

                header("Refresh:2; url=dashboard.php");
            } else {
                echo "Invalid Password. Please Try again";
            }

        } else {
            echo "Invalid Student Id. Please Try again";
        }
    }

} catch (PDOException $e) {
    die("Database Error " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
</head>
<body>


<form method="POST">
    StudentId:
    <input type="text" name="student_id">

    Password:
    <input type="password" name="password">

    <button type="submit">Login</button>
</form>

</body>
</html>
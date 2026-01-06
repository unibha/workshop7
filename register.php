<?php
require 'db.php';

try {

    if ($_SERVER['REQUEST_METHOD'] === "POST") {

        $student_id = trim($_POST['student_id']);
        $name       = trim($_POST['name']);
        $password   = trim($_POST['password']);

        if ($student_id === "" || $name === "" || $password === "") {
            echo "All fields are required";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO students(student_id, full_name, password_hash)
                VALUES(?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $name, $hashedPassword]);

        echo "Student Added Successfully!";
        header("Refresh:2; url=login.php");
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
    <title>Register</title>
</head>
<body>

<form method="POST">
    StudentId: <input type="text" name="student_id" required>
    Name: <input type="text" name="name" required>
    Password: <input type="password" name="password" required>
    <button type="submit">Register</button>
</form>

</body>
</html>

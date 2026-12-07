<?php
include "db.php";
$message = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric      = $_POST['matric'];
    $name        = $_POST['name'];
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $accessLevel = $_POST['accessLevel'];

    $stmt = $conn->prepare(
        "INSERT INTO users (matric, name, password, accessLevel) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $matric, $name, $password, $accessLevel);

        if ($stmt->execute()) {
        $message = "Registration successful! <a href='login.php'>Login here</a>";
        $msgClass = "success";
    } else {
        $message = "Error: matric may already exist.";
        $msgClass = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Registration</h2>

        <?php if ($message != "") { ?>
            <div class="alert <?php echo $msgClass; ?>"><?php echo $message; ?></div>
        <?php } ?>

        <form method="post" action="">
            <label>Matric</label>
            <input type="text" name="matric" required>

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Access Level</label>
            <select name="accessLevel">
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <p class="footer-link">Already registered? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
<?php
session_start();
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['matric']      = $user['matric'];
        $_SESSION['name']        = $user['name'];
        $_SESSION['accessLevel'] = $user['accessLevel'];
        header("Location: users.php");
        exit();
    } else {
        $error = "Invalid matric or password, try login again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Login</h2>

        <?php if ($error != "") { ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="post" action="">
            <label>Matric</label>
            <input type="text" name="matric" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p class="footer-link">Not registered yet? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
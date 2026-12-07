<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric      = $_POST['matric'];
    $name        = $_POST['name'];
    $accessLevel = $_POST['accessLevel'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, accessLevel = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $accessLevel, $matric);
    $stmt->execute();

    header("Location: users.php");
    exit();
}

$matric = $_GET['matric'];
$stmt = $conn->prepare("SELECT matric, name, accessLevel FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Update User</h2>

        <form method="post" action="">
            <label>Matric</label>
            <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

            <label>Access Level</label>
            <select name="accessLevel">
                <option value="student"  <?php if ($user['accessLevel']=="student")  echo "selected"; ?>>Student</option>
                <option value="lecturer" <?php if ($user['accessLevel']=="lecturer") echo "selected"; ?>>Lecturer</option>
            </select>

            <button type="submit">Update</button>
        </form>

        <p class="footer-link"><a href="users.php">← Cancel</a></p>
    </div>
</body>
</html>
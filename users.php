<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include "db.php";

$result = $conn->query("SELECT matric, name, accessLevel FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card wide">
        <h2>Users List</h2>

        <div class="topbar">
            <span>Welcome, <strong><?php echo $_SESSION['name']; ?></strong></span>
            <a href="logout.php" class="btn btn-grey">Logout</a>
        </div>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Access Level</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['matric']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><span class="badge"><?php echo $row['accessLevel']; ?></span></td>
                <td>
                    <a class="btn btn-edit"
                       href="update.php?matric=<?php echo $row['matric']; ?>">Update</a>
                    <a class="btn btn-delete"
                       href="delete.php?matric=<?php echo $row['matric']; ?>"
                       onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
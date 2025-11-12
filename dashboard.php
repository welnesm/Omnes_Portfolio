<?php
session_start();
require "../db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM contact_messages ORDER BY date_sent DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>All Contact Messages</h2>
<a href="logout.php">Logout</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Date Sent</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['message']; ?></td>
            <td><?= $row['date_sent']; ?></td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>

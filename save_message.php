<?php
require "db.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, message)
            VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<h3>Message sent successfully!</h3>";
        echo "<a href='contact.php'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

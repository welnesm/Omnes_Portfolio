<?php
$name = "";

if (isset($_POST['step1'])) {
    $name = $_POST['name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
</head>
<body>

<?php if ($name == ""): ?>
    <h2>Step 1: Tell me your name</h2>

    <form action="" method="POST">
        <input type="text" name="name" required placeholder="Enter your name">
        <button type="submit" name="step1">Submit</button>
        <a href="index.php"><br><br>Go to Home Page</a>
    </form>

<?php else: ?>
    <h2>Welcome <?php echo $name; ?> to my Portfolio!</h2>

    <h3>Contact Form</h3>

    <form action="save_message.php" method="POST">
        <input type="hidden" name="name" value="<?php echo $name; ?>">

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" required></textarea><br><br>

        <button type="submit" name="submit">Send Message</button>
    </form>
<?php endif; ?>

</body>
</html>

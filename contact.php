<?php
include 'includes/header.php';
include 'config.php'; // database connection


$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "✅ Message sent successfully!";
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }

        $stmt->close();
    } else {
        $error = "⚠️ All fields are required.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="assests/contact.css">
</head>
<body>

<h2>Contact Us</h2>
<p>Feel free to reach out to us with any questions or comments!</p>

<?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="message error"><?= $error ?></div>
<?php endif; ?>

<form method="post" action="">
    <label>Name:<br>
        <input type="text" name="name" required>
    </label><br><br>
    <label>Email:<br>
        <input type="email" name="email" required>
    </label><br><br>
    <label>Message:<br>
        <textarea name="message" rows="5" required></textarea>
    </label><br><br>
    <button type="submit">Send</button>
</form>


</body>
</html>
<?php include 'includes/footer.php';
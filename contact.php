<?php
session_start();
include 'config.php';

$message = '';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message_text = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name,email,message) VALUES ('$name','$email','$message_text')";
    if($conn->query($sql)){
        $message = "Your message has been sent successfully!";
    } else {
        $message = "Failed to send message!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .contact-container { max-width: 600px; margin: 50px auto; background:white; padding:40px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2);}
        .btn-primary { width: 100%; }
        h2 { text-align:center; margin-bottom:30px; }
    </style>
</head>
<body>

<div class="container contact-container">
    <h2>Contact Us</h2>
    <?php if($message) echo "<p class='text-success text-center'>$message</p>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Send Message</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
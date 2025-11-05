<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Swapify</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff8ef; padding: 40px; }
        h1 { color: #006666; }
        p { max-width: 700px; line-height: 1.6; color: #444; }
        form { max-width: 500px; margin-top: 20px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #e68a00; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #cc7700; }
    </style>
</head>
<body>
    <h1>Contact Us</h1>
    <p>If you have any questions or suggestions, feel free to reach out using the form below.</p>
    
    <form action="send_message.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
    </form>
<?php include 'footer.php'; ?>
</body>
</html>

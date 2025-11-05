<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQ - Swapify</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff8ef; padding: 40px; }
        h1 { color: #006666; }
        h3 { color: #e68a00; margin-top: 20px; }
        p { max-width: 700px; line-height: 1.6; color: #444; }
/* ✅ Responsive for mobile screens */
@media (max-width: 600px) {
    body { padding: 10px; }
    form { width: 95%; padding: 15px; }
    input { width: 100%; }
    button, .back-btn { width: 100%; }
    img { width: 80px; height: auto; }
}

    </style>
</head>
<body>
    <h1>Frequently Asked Questions</h1>
    
    <h3>1. How do I register?</h3>
    <p>Click the "Register" button in the navigation bar and fill out the form to create an account.</p>
    
    <h3>2. How can I add my book?</h3>
    <p>After logging in, go to "Add Book" and fill in the book details.</p>
    
    <h3>3. Is borrowing free?</h3>
    <p>Yes! Swapify is completely free for users who want to share and borrow books.</p>
<?php include 'footer.php'; ?>
</body>
</html>

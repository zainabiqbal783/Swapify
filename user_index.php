<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; text-align: center; padding: 50px; }
        .container { background: white; padding: 20px; border-radius: 8px; display: inline-block; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        a { display: block; margin: 10px 0; text-decoration: none; padding: 10px; background: #007bff; color: white; border-radius: 5px; }
        a:hover { background: #0056b3; }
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
    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
        <p>User Dashboard</p>

        <a href="view_books.php">📖 View Books</a>
        <a href="borrow_book.php">📥 Borrow Book</a>
        <a href="add_book.php">➕ Add Book</a> <!-- NEW OPTION -->
        <a href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Exchange System</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('images/library-bg.jpg') no-repeat center center/cover;
            color: white;
        }
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        h1 {
            font-size: 35px;
            margin-bottom: 25px;
            text-shadow: 0px 2px 5px rgba(0,0,0,0.6);
        }
        .btn {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            padding: 14px 35px;
            margin: 12px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            transition: 0.3s ease-in-out;
        }
        .btn:hover {
            transform: scale(1.08);
            box-shadow: 0 0 20px rgba(143, 148, 251, 0.9), 
                        0 0 30px rgba(78, 84, 200, 0.8);
        }

        /* Swap Requests button */
        .swap-btn {
            background: linear-gradient(135deg, #ff9966, #ff5e62);
        }
        .swap-btn:hover {
            box-shadow: 0 0 20px rgba(255,94,98,0.9), 
                        0 0 30px rgba(255,153,102,0.8);
        }

        /* Logout button */
        .logout {
            background: linear-gradient(135deg, #ff4b2b, #ff416c);
        }
        .logout:hover {
            box-shadow: 0 0 20px rgba(255,65,108,0.9), 
                        0 0 30px rgba(255,75,43,0.8);
        }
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
        <h1>Welcome, <?php echo ucfirst($_SESSION['username']); ?>!</h1>

        <!-- Common features for both admin and user -->
        <a class="btn" href="view_books.php">📖 View Books</a>
        <a class="btn" href="borrow_books.php">📕 Borrow Book</a>
        <a class="btn" href="add_book.php">➕ Add Book</a>
        <a class="btn" href="borrow_history.php">📚 Borrow History</a>
        <a class="btn swap-btn" href="swap_requests.php">🔄 Swap Requests</a>

        <!-- Admin-only features -->
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a class="btn" href="update_books.php">✏️ Update Books</a>
            <a class="btn" href="view_messages.php">💬 View Messages</a>
        <?php } ?>

        <a class="btn logout" href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>

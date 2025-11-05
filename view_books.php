<?php 
session_start();
include 'db_connect.php';

// check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff8ef;
            padding: 20px; 
        }
        h2 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 20px;
        }
        .top-bar {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            text-align: center;
            background: #009688;   /* Teal */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s ease;
            font-size: 14px;
        }
        .btn:hover { 
            background: #00796b;
        }

        /* Search Bar */
        .search-box {
            width: 95%;
            margin: auto;
            text-align: center;
            margin-bottom: 20px;
        }
        .search-box input[type="text"] {
            width: 60%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .search-box input[type="submit"] {
            padding: 10px 15px;
            border: none;
            background: #009688;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .search-box input[type="submit"]:hover {
            background: #00796b;
        }

        /* Card Layout */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            width: 95%;
            margin: auto;
        }
        .card {
            background: #ffffffcc;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            overflow: hidden;
            text-align: center;
            padding: 15px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }
        .card h3 {
            margin: 10px 0 5px;
            font-size: 18px;
            color: #333;
        }
        .card p {
            margin: 3px 0;
            font-size: 14px;
            color: #555;
        }
        .status-available { color: green; font-weight: bold; }
        .status-borrowed { color: red; font-weight: bold; }

        /* Swap button */
        .swap-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: #28a745;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s ease;
        }
        .swap-btn:hover {
            background: #218838;
        }
        .own-book {
            color: gray;
            font-size: 12px;
            margin-top: 10px;
        }

        /* Popup Styles */
        .popup {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.6);
            overflow: auto;
            padding-top: 50px;
        }
        .popup-content {
            background: #fff;
            margin: auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 900px;
            position: relative;
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.9);}
            to {opacity: 1; transform: scale(1);}
        }
        .close-btn {
            position: absolute;
            top: 10px; 
            right: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
        }
        .close-btn:hover {
            color: red;
        }
    </style>
</head>
<body>
    <h2>Book List</h2>

    <!-- Top Bar -->
    <div class="top-bar">
        <a class="btn" href="index.php">Back to Home</a>
        <button class="btn" onclick="document.getElementById('popup').style.display='block'">Recommended for You</button>
    </div>

    <!-- Search Bar -->
    <div class="search-box">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by title or author..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : '' ?>">
            <input type="submit" value="Search">
        </form>
    </div>

    <!-- Main Book List -->
    <div class="card-container">
        <?php
        $where = "";
        if (isset($_GET['search']) && $_GET['search'] != "") {
            $search = mysqli_real_escape_string($conn, $_GET['search']);
            $where = "WHERE title LIKE '%$search%' OR author LIKE '%$search%'";
        }

        $result = mysqli_query($conn, "SELECT * FROM books $where");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $status_class = $row['status'] === 'Available' ? 'status-available' : 'status-borrowed';

                echo "
                <div class='card'>
                    <img src='uploads/{$row['image']}' alt='Book Image'>
                    <h3>{$row['title']}</h3>
                    <p><strong>Author:</strong> {$row['author']}</p>
                    <p><strong>Price:</strong> {$row['price']}</p>
                    <p class='{$status_class}'><strong>Status:</strong> {$row['status']}</p>
                    <p><strong>Owner:</strong> {$row['owner_name']}</p>
                    <p><strong>Contact:</strong> {$row['owner_contact']}</p>
                ";
                if ($row['owner_name'] != $_SESSION['username']) {
                    echo "<a class='swap-btn' href='swap_request.php?book_id={$row['id']}'>Request Swap</a>";
                } else {
                    echo "<p class='own-book'>This is your book</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; color:#555;'>No books found.</p>";
        }
        ?>
    </div>

    <!-- Popup -->
    <div id="popup" class="popup">
        <div class="popup-content">
            <span class="close-btn" onclick="document.getElementById('popup').style.display='none'">&times;</span>
            <h3>Recommended for You</h3>
            <div class="card-container">
                <?php
                $recommend = mysqli_query($conn, "SELECT * FROM books ORDER BY RAND() LIMIT 4");
                if (mysqli_num_rows($recommend) > 0) {
                    while ($row = mysqli_fetch_assoc($recommend)) {
                        $status_class = $row['status'] === 'Available' ? 'status-available' : 'status-borrowed';
                        echo "
                        <div class='card'>
                            <img src='uploads/{$row['image']}' alt='Book Image'>
                            <h3>{$row['title']}</h3>
                            <p><strong>Author:</strong> {$row['author']}</p>
                            <p><strong>Price:</strong> {$row['price']}</p>
                            <p class='{$status_class}'><strong>Status:</strong> {$row['status']}</p>
                        </div>";
                    }
                } else {
                    echo "<p style='text-align:center; color:#555;'>No recommendations available.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>

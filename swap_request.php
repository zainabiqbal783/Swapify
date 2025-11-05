<?php
session_start();
include 'db_connect.php';

// if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$requester = $_SESSION['username'];

// book the user wants
if (!isset($_GET['book_id'])) {
    echo "No book selected!";
    exit();
}
$requested_book_id = intval($_GET['book_id']);

// find owner of requested book
$bookQuery = mysqli_query($conn, "SELECT * FROM books WHERE id=$requested_book_id");
if (mysqli_num_rows($bookQuery) == 0) {
    echo "Book not found!";
    exit();
}
$book = mysqli_fetch_assoc($bookQuery);
$owner_username = $book['owner_name'];

// handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $offered_book_id = intval($_POST['offered_book']);

    // insert into exchanges
    $insert = mysqli_query($conn, "INSERT INTO exchanges 
        (requester_username, owner_username, requested_book_id, offered_book_id, status) 
        VALUES ('$requester', '$owner_username', '$requested_book_id', '$offered_book_id', 'Pending')");

    if ($insert) {
        echo "<p style='color:green; text-align:center;'>Swap request sent successfully!</p>";
        echo "<p style='text-align:center;'><a href='view_books.php'>Back to Books</a></p>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// fetch books owned by logged in user (to offer)
$myBooks = mysqli_query($conn, "SELECT * FROM books WHERE owner_name='$requester'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Swap</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; }
        select, input[type="submit"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Request Swap</h2>
        <p>You want <strong><?php echo $book['title']; ?></strong> (owned by <?php echo $owner_username; ?>).</p>

        <form method="POST">
            <label for="offered_book">Select one of your books to offer:</label>
            <select name="offered_book" id="offered_book" required>
                <option value="">-- Choose a book --</option>
                <?php while ($myBook = mysqli_fetch_assoc($myBooks)) { ?>
                    <option value="<?php echo $myBook['id']; ?>">
                        <?php echo $myBook['title'] . " by " . $myBook['author']; ?>
                    </option>
                <?php } ?>
            </select>
            <input type="submit" value="Send Swap Request">
        </form>
        <p style="text-align:center;"><a href="view_books.php">Cancel</a></p>
    </div>
</body>
</html>

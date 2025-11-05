<?php
// borrow_books.php
session_start();
require 'db_connect.php';

/**
 * This file:
 * 1) lists all books with status = 'Available'
 * 2) lets a user enter their name/contact to borrow a book
 * 3) INSERTs a row into borrowed_books + UPDATEs books.status = 'Borrowed'
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow'])) {
    $book_id = (int)($_POST['book_id'] ?? 0);
    $name    = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');

    if ($book_id > 0 && $name !== '' && $contact !== '') {
        try {
            $conn->begin_transaction();

            // Lock the book row to avoid race conditions
            $stmt = $conn->prepare("SELECT status FROM books WHERE id = ? FOR UPDATE");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();
            $stmt->bind_result($status);
            if (!$stmt->fetch()) {
                throw new Exception("Book not found.");
            }
            $stmt->close();

            if (strcasecmp($status, 'Available') !== 0) {
                throw new Exception("This book is not available.");
            }

            // Log the borrow
            $stmt = $conn->prepare("
                INSERT INTO borrowed_books (book_id, borrower_name, borrower_contact)
                VALUES (?, ?, ?)
            ");
            $stmt->bind_param("iss", $book_id, $name, $contact);
            $stmt->execute();
            $stmt->close();

            // Update book status
            $stmt = $conn->prepare("UPDATE books SET status = 'Borrowed' WHERE id = ?");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $message = "Book borrowed successfully.";
        } catch (Throwable $e) {
            $conn->rollback();
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Borrow Books</title>

    <!-- ✅ Added for mobile responsiveness -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff8ef;   /* same cream background as Contact page */
            padding: 20px; 
        }
        h2 { 
            text-align: center; 
            color: #333; 
        }
        .back-btn {
            display: block; 
            width: 150px; 
            margin: 20px auto; 
            padding: 8px;
            text-align: center; 
            background: #007bff; 
            color: #fff; 
            text-decoration: none; 
            border-radius: 4px;
        }
        .back-btn:hover { background: #0056b3; }
        .msg {
            max-width: 95%; 
            margin: 0 auto 15px; 
            padding: 10px; 
            border-radius: 6px;
            background: #ffffffcc;  /* soft white box */
            border: 1px solid #ddd; 
            color: #333;
        }
        table {
            width: 95%; 
            margin: auto; 
            border-collapse: collapse; 
            background: #ffffffcc;  /* lightened for cream theme */
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            text-align: center; 
        }
        th { 
            background: #eee; 
        }
        img { 
            width: 80px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 4px;
        }
        input[type="text"] { 
            padding: 6px; 
            width: 140px; 
            margin-bottom: 6px; 
            border: 1px solid #ccc; 
            border-radius: 4px;
        }
        input[type="submit"] {
            background: #28a745; 
            color: #fff; 
            padding: 6px 12px; 
            border: 0; 
            border-radius: 4px; 
            cursor: pointer;
        }
        input[type="submit"]:hover { 
            background: #218838; 
        }
    </style>
</head>
<body>
    <h2>Borrow Available Books</h2>
    <a class="back-btn" href="index.php">Back to Home</a>

    <?php if ($message !== ''): ?>
        <div class="msg"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Owner</th>
            <th>Contact</th>
            <th>Borrow</th>
        </tr>
        <?php
        $sql = "SELECT id, image, title, author, price, owner_name, owner_contact
                FROM books
                WHERE status = 'Available'
                ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Book Image"></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['author']); ?></td>
            <td><?php echo htmlspecialchars($row['price']); ?></td>
            <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
            <td><?php echo htmlspecialchars($row['owner_contact']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="book_id" value="<?php echo (int)$row['id']; ?>">
                    <input type="text" name="name" placeholder="Your Name" required><br>
                    <input type="text" name="contact" placeholder="Your Contact" required><br>
                    <input type="submit" name="borrow" value="Borrow">
                </form>
            </td>
        </tr>
        <?php
            endwhile;
        else:
            echo '<tr><td colspan="7">No available books at the moment.</td></tr>';
        endif;
        ?>
    </table>
</body>
</html>

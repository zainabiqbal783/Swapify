<?php
session_start();
require 'db_connect.php';

if (isset($_GET['id']) && isset($_SESSION['username'])) {
    $borrow_id = intval($_GET['id']);
    $username = $_SESSION['username'];

    // Only allow return if this user is the one who borrowed it
    $stmt = $conn->prepare("UPDATE borrowed_books 
                            SET returned_at = NOW() 
                            WHERE id = ? AND borrower_name = ? AND returned_at IS NULL");
    $stmt->bind_param("is", $borrow_id, $username);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Update book status back to Available
        $conn->query("UPDATE books b 
                      JOIN borrowed_books bb ON b.id = bb.book_id 
                      SET b.status = 'Available'
                      WHERE bb.id = $borrow_id");

        echo "<script>alert('Book returned successfully!'); window.location='borrow_history.php';</script>";
    } else {
        echo "<script>alert('You cannot return this book.'); window.location='borrow_history.php';</script>";
    }
} else {
    echo "Invalid request.";
}
?>

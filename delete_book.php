<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM books WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_books.php"); // Redirect back to book list
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>

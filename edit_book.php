<?php
include 'db_connect.php';

// Check if book ID is provided
if (!isset($_GET['id'])) {
    die("Book ID not provided.");
}
$id = $_GET['id'];

// Fetch book details
$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}

// Update book details
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $owner_name = $_POST['owner_name'];
    $owner_contact = $_POST['owner_contact'];

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $target_dir = "uploads/";

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($image_name);
        move_uploaded_file($image_tmp, $target_file);

        $sql = "UPDATE books SET title='$title', author='$author', price='$price', owner_name='$owner_name', owner_contact='$owner_contact', image='$image_name' WHERE id=$id";
    } else {
        // Update without image
        $sql = "UPDATE books SET title='$title', author='$author', price='$price', owner_name='$owner_name', owner_contact='$owner_contact' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: update_books.php");
        exit();
    } else {
        echo "Error updating book: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>				Q
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; text-align: center; }
        form { background: #fff; padding: 20px; border-radius: 5px; display: inline-block; }
        input { padding: 8px; margin: 8px 0; width: 250px; border: 1px solid #ccc; border-radius: 4px; }
        img { width: 100px; height: 120px; margin-top: 10px; }
        button { padding: 8px 15px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .back-btn {
            display: block;
            width: 150px;
            margin: 10px auto;
            padding: 8px;
            text-align: center;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover { background: #5a6268; }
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
    <h2>Edit Book</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" value="<?php echo $book['title']; ?>" required><br>
        <input type="text" name="author" value="<?php echo $book['author']; ?>" required><br>
        <input type="number" step="0.01" name="price" value="<?php echo $book['price']; ?>" required><br>
        <input type="text" name="owner_name" value="<?php echo $book['owner_name']; ?>" required><br>
        <input type="text" name="owner_contact" value="<?php echo $book['owner_contact']; ?>" required><br>
        <p>Current Image:</p>
        <img src="uploads/<?php echo $book['image']; ?>" alt="Book Image"><br>
        <input type="file" name="image" accept="image/*"><br>
        <button type="submit" name="update">Update Book</button>
    </form>
    <a class="back-btn" href="update_books.php">Cancel</a>
</body>
</html>

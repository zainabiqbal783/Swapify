<?php
include 'db_connect.php';

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $owner_name = $_POST['owner_name'];
    $owner_contact = $_POST['owner_contact'];

    // Handle image upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $target_dir = "uploads/";

    // Create uploads folder if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($image_name);
    move_uploaded_file($image_tmp, $target_file);

    // Insert into database
    $sql = "INSERT INTO books (title, author, price, owner_name, owner_contact, image, status) 
            VALUES ('$title', '$author', '$price', '$owner_name', '$owner_contact', '$image_name', 'Available')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Book added successfully!'); window.location='view_books.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>

    <!-- ✅ Added for mobile responsiveness -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff8ef;   /* cream background */
            text-align: center; 
            padding: 20px; 
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        form { 
            background: #ffffffcc;   /* soft white box */
            padding: 25px; 
            border-radius: 8px; 
            display: inline-block; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        input { 
            padding: 10px; 
            margin: 10px 0; 
            width: 250px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            font-size: 14px;
        }

        /* Primary Button (Add Book) */
        button { 
            padding: 10px 18px; 
            background: #009688;  /* Teal */
            color: #fff; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 14px;
            transition: background 0.3s ease;
        }
        button:hover { 
            background: #00796b;   /* Darker teal */
        }

        /* Secondary Button (Back to Home) */
        a { 
            text-decoration: none; 
            color: white; 
            padding: 10px 18px; 
            background: #6c757d;   /* Neutral gray */
            border-radius: 6px; 
            font-size: 14px;
            margin-top: 15px;
            display: inline-block;
            transition: background 0.3s ease;
        }
        a:hover { 
            background: #5a6268; 
        }
    </style>
</head>
<body>
    <h2>Add a New Book</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Book Title" required><br>
        <input type="text" name="author" placeholder="Author" required><br>
        <input type="number" step="0.01" name="price" placeholder="Price" required><br>
        <input type="text" name="owner_name" placeholder="Your Name" required><br>
        <input type="text" name="owner_contact" placeholder="Your Contact Info" required><br>
        <input type="file" name="image" accept="image/*" required><br>
        <button type="submit" name="add">Add Book</button>
    </form>
    <br><br>
    <a href="index.php">Back to Home</a>
</body>
</html>

<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Books</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; }
        h2 { color: #333; text-align: center; }
        table { border-collapse: collapse; width: 80%; margin: auto; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        a.delete-btn { color: red; text-decoration: none; font-weight: bold; }
        a.delete-btn:hover { text-decoration: underline; }
        .back-btn {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 8px;
            text-align: center;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Delete Books</h2>
    <a class="back-btn" href="index.php">Back to Home</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM books");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['price']}</td>
                    <td><a class='delete-btn' href='delete_book.php?id={$row['id']}' onclick='return confirm(\"Delete this book?\");'>Delete</a></td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>

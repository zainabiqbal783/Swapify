<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff8ef;  /* Cream background */
            padding: 20px; 
            margin: 0;
        }
        h2 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 20px;
        }
        table { 
            border-collapse: collapse; 
            width: 95%; 
            margin: auto; 
            background: #ffffffcc; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.15); 
            border-radius: 8px;
            overflow: hidden;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 10px; 
            text-align: center; 
            font-size: 14px;
        }
        th { 
            background: #007bff;   /* Changed to blue */
            color: white; 
        }
        tr:nth-child(even) { background: #fdf3ea; }
        tr:hover { background: #eaf3ff; } /* Light blue hover */
        img { 
            width: 80px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 6px; 
        }
        a { 
            text-decoration: none; 
            padding: 6px 12px; 
            border-radius: 6px; 
            color: white; 
            font-size: 13px;
        }
        .edit { background: #28a745; }
        .edit:hover { background: #218838; }
        .delete { background: #dc3545; }
        .delete:hover { background: #c82333; }
        .back-btn {
            display: block;
            width: 160px;
            margin: 15px auto 25px;
            padding: 10px;
            text-align: center;
            background: #007bff;  /* Changed to blue */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
        }
        .back-btn:hover { background: #0056b3; } /* Darker blue hover */
        .status-available { color: green; font-weight: bold; }
        .status-borrowed { color: red; font-weight: bold; }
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
    <h2>📚 Manage Books</h2>
    <a class="back-btn" href="index.php">⬅ Back to Home</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Status</th>
            <th>Owner</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM books");
        while ($row = mysqli_fetch_assoc($result)) {
            $status_class = $row['status'] === 'Available' ? 'status-available' : 'status-borrowed';
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td><img src='uploads/{$row['image']}' alt='Book Image'></td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['price']}</td>
                    <td class='{$status_class}'>{$row['status']}</td>
                    <td>{$row['owner_name']}</td>
                    <td>{$row['owner_contact']}</td>
                    <td>
                        <a class='edit' href='edit_book.php?id={$row['id']}'>✏ Edit</a>
                        <a class='delete' href='delete_book.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this book?\");'>🗑 Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>

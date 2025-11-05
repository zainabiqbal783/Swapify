<?php
include 'db_connect.php';
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Messages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8ef;  /* Cream background */
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        .back-btn {
            display: block;
            width: 160px;
            margin: 0 auto 25px;
            padding: 10px;
            text-align: center;
            background: #007bff;   /* Teal-blue */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
        }
        .back-btn:hover { background: #0056b3; } /* Darker blue */
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto;
            background: #ffffffcc;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #007bff;  /* Teal-blue header */
            color: white;
        }
        tr:nth-child(even) { background: #fdf3ea; }
        tr:hover { background: #eaf3ff; } /* Light blue hover */
        td { color: #333; }
    </style>
</head>
<body>
    <h1>📩 Contact Messages</h1>
    <a class="back-btn" href="index.php">⬅ Back to Home</a>
    <table>
        <tr>
            <th>ID</th>
            <th>👤 Name</th>
            <th>📧 Email</th>
            <th>💬 Message</th>
            <th>📅 Date</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['message'] ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

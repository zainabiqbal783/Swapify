<?php session_start(); require 'db_connect.php'; mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); $conn->set_charset('utf8mb4'); ?> <!DOCTYPE html> <html lang="en"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Makes it mobile responsive --> <title>Borrow History</title> <style> body { font-family: Arial, sans-serif; background: #fff8ef; /* cream background */ padding: 20px; } h2 { text-align: center; color: #333; margin-bottom: 20px; } .back-btn { display: block; width: 150px; margin: 20px auto; padding: 8px; text-align: center; background: #007bff; color: #fff; text-decoration: none; border-radius: 6px; } .back-btn:hover { background: #0056b3; }
    table { 
        width: 100%; 
        margin: auto; 
        border-collapse: collapse;
        background: #ffffffcc;  /* soft white table box */
        box-shadow: 0 2px 6px rgba(0,0,0,0.15); 
        border-radius: 6px;
        overflow: hidden;
    }
    th, td { 
        border: 1px solid #ccc; 
        padding: 10px; 
        text-align: center; 
        font-size: 14px;
    }
    th { 
        background: #eee; 
    }
    .return-btn {
        background: #28a745;   /* green action button */
        color: #fff;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
    }
    .return-btn:hover { background: #218838; }

    /* ✅ Responsive styling for small screens */
    @media screen and (max-width: 768px) {
        body { padding: 10px; }
        table, thead, tbody, th, td, tr {
            display: block;
        }
        th {
            display: none; /* Hide headers for mobile */
        }
        tr {
            margin-bottom: 15px;
            background: #ffffffcc;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        td {
            border: none;
            position: relative;
            text-align: left;
            padding-left: 50%;
        }
        td::before {
            position: absolute;
            left: 10px;
            width: 45%;
            white-space: nowrap;
            font-weight: bold;
            color: #333;
        }
        td:nth-of-type(1)::before { content: "Book Title"; }
        td:nth-of-type(2)::before { content: "Borrower Name"; }
        td:nth-of-type(3)::before { content: "Borrower Contact"; }
        td:nth-of-type(4)::before { content: "Borrowed At"; }
        td:nth-of-type(5)::before { content: "Returned At"; }
    }
</style>

</head> <body> <h2>Borrow History</h2> <a class="back-btn" href="index.php">Back to Home</a>
<table>
    <tr>
        <th>Book Title</th>
        <th>Borrower Name</th>
        <th>Borrower Contact</th>
        <th>Borrowed At</th>
        <th>Returned At</th>
    </tr>
    <?php
    $sql = "SELECT bb.id as borrow_id, bb.borrower_name, bb.borrower_contact, 
                   bb.borrowed_at, bb.returned_at, bb.book_id, b.title
            FROM borrowed_books bb
            JOIN books b ON bb.book_id = b.id
            ORDER BY bb.borrowed_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['borrower_name']); ?></td>
        <td><?php echo htmlspecialchars($row['borrower_contact']); ?></td>
        <td><?php echo $row['borrowed_at']; ?></td>
        <td>
            <?php if ($row['returned_at']): ?>
                <?php echo $row['returned_at']; ?>
            <?php elseif ($row['borrower_name'] === $_SESSION['username']): ?>
                <a href="return_book.php?id=<?php echo $row['borrow_id']; ?>" class="return-btn">Return</a>
            <?php else: ?>
                Not Returned
            <?php endif; ?>
        </td>
    </tr>
    <?php
        endwhile;
    else:
        echo '<tr><td colspan="5">No borrow history yet.</td></tr>';
    endif;
    ?>
</table>

</body> </html>
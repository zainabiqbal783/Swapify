<?php
session_start();
include 'db_connect.php';

// check if logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['username'];

// handle accept/reject action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $exchangeId = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'accept') {
        mysqli_query($conn, "UPDATE exchanges SET status='Accepted' WHERE id=$exchangeId AND owner_username='$currentUser'");
    } elseif ($action == 'reject') {
        mysqli_query($conn, "UPDATE exchanges SET status='Rejected' WHERE id=$exchangeId AND owner_username='$currentUser'");
    }
}

// get swap requests for current user
$result = mysqli_query($conn, "
    SELECT e.id, e.status, e.requester_username, 
           rb.title AS requested_title, rb.author AS requested_author, 
           ob.title AS offered_title, ob.author AS offered_author
    FROM exchanges e
    JOIN books rb ON e.requested_book_id = rb.id
    JOIN books ob ON e.offered_book_id = ob.id
    WHERE e.owner_username='$currentUser'
    ORDER BY e.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Swap Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8ef;  /* cream background */
            padding: 20px;
        }
        h2 { 
            text-align: center; 
            margin-bottom: 20px; 
            color: #333;
        }
        p a {
            display: inline-block;
            padding: 8px 14px;
            background: #007bff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        p a:hover { background: #0056b3; }

        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
            background: #ffffffcc; /* soft white table box */
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            border-radius: 6px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #eee; }
        tr:nth-child(even) { background: #fdf3e7; } /* very light cream alternate row */

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .accept { background: #28a745; }
        .reject { background: #dc3545; }
        .accept:hover { background: #218838; }
        .reject:hover { background: #c82333; }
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
    <h2>Swap Requests for You</h2>
    <p style="text-align:center;"><a href="index.php">Back to Home</a></p>

    <table>
        <tr>
            <th>Requester</th>
            <th>Requested Book</th>
            <th>Offered Book</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0) { 
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['requester_username']); ?></td>
                    <td><?php echo htmlspecialchars($row['requested_title'])." by ".htmlspecialchars($row['requested_author']); ?></td>
                    <td><?php echo htmlspecialchars($row['offered_title'])." by ".htmlspecialchars($row['offered_author']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a class="btn accept" href="?action=accept&id=<?php echo $row['id']; ?>">Accept</a>
                            <a class="btn reject" href="?action=reject&id=<?php echo $row['id']; ?>">Reject</a>
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>
                </tr>
        <?php } } else { ?>
            <tr>
                <td colspan="5">No swap requests yet.</td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

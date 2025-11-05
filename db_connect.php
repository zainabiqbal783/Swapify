<?php
$host = "127.0.0.1";    // MySQL host
$user = "root";         // MySQL username (default is root)
$pass = "zainabiqbal1234!";             // MySQL password (if you set a password, write it here)
$dbname = "book_exchangedatabase";  // Database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected to database successfully!";
}
?>


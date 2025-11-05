<?php
include 'db_connect.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, message) 
            VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Thank you! Your message has been sent.');
                window.location.href='contact.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

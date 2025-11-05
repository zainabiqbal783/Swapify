<?php
include 'db_connect.php';
$message = "";

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // simple hashing (you may upgrade to password_hash later)

    // Check if username or email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ Username or Email already exists!";
    } else {
        $query = "INSERT INTO users (fullname, email, username, password, role) 
                  VALUES ('$fullname', '$email', '$username', '$password', 'user')";
        if (mysqli_query($conn, $query)) {
            $message = "✅ Registration successful! You can now login.";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff8ef; /* Cream background */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }
        .box { 
            background: #ffffffcc; 
            padding: 25px; 
            border-radius: 12px; 
            width: 340px; 
            text-align: center; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.15); 
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input { 
            width: 90%; 
            padding: 10px; 
            margin: 8px 0; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            font-size: 14px;
        }
        button { 
            background: #009688; /* ✅ Teal (Option 2) */
            color: white; 
            padding: 12px; 
            border: none; 
            width: 95%; 
            border-radius: 6px; 
            font-size: 16px;
            cursor: pointer; 
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        button:hover { 
            background: #00796b; /* Darker teal on hover */
        }
        .msg { 
            font-size: 14px; 
            margin-bottom: 10px; 
        }
        p { 
            margin-top: 15px; 
        }
        p a { 
            color: #007bff; 
            text-decoration: none; 
        }
        p a:hover { 
            text-decoration: underline; 
        }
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
    <div class="box">
        <h2>Register</h2>
        <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="register">Register</button>
        </form>
        <p><a href="login.php">Already have an account? Login here</a></p>
    </div>
</body>
</html>

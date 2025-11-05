<?php 
session_start(); 
include 'db_connect.php'; 

if (isset($_POST['login'])) { 
    $username_or_email = mysqli_real_escape_string($conn, $_POST['username']); 
    $password = md5($_POST['password']); 

    $query = "SELECT * FROM users WHERE (username='$username_or_email' OR email='$username_or_email') AND password='$password'"; 
    $result = mysqli_query($conn, $query); 
    $user = mysqli_fetch_assoc($result); 

    if ($user) { 
        $_SESSION['username'] = $user['username']; 
        $_SESSION['fullname'] = $user['fullname']; 
        $_SESSION['role'] = $user['role']; 

        // Redirect based on role
        header("Location: index.php"); 
        exit(); 
    } else { 
        $error = "Invalid username/email or password!"; 
    } 
} 
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
        .login-box {
            background: #ffffffcc; /* Soft white */
            padding: 25px;
            border-radius: 12px;
            width: 340px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
        }
        .logo {
            width: 100px;
            margin-bottom: 15px;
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
        .error {
            color: red;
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
    <div class="login-box">
        <!-- ✅ Logo -->
        <img src="images/booknextlogo.png" alt="BookNest Logo" class="logo">

        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username or Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="login">Login</button>
        </form>

        <p><a href="register.php">New user? Register here</a></p>
    </div>
</body>
</html>

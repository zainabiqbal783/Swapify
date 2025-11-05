<!DOCTYPE html> <html lang="en"> <head> <meta charset="UTF-8"> <title>Welcome - Book Exchange System</title>
<!-- ✅ Mobile responsiveness -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #fff8ef;
    }

    /* Navigation */
    nav {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        padding: 20px 40px;
        font-size: 14px;
        background: #f5f5f5;
    }
    nav a {
        text-decoration: none;
        margin-left: 30px;
        color: #444;
        font-weight: bold;
    }
    nav a:hover {
        color: #e68a00;
    }

    /* Layout wrapper */
    .wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 100vh;
        flex-wrap: wrap;
    }

    /* Left content */
    .content {
        flex: 1;
        padding: 60px;
    }
    .content h1 {
        font-size: 40px;
        color: #006666;
        margin-bottom: 20px;
    }
    .content p {
        max-width: 500px;
        color: #555;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        background: #e68a00;
        color: #fff;
        padding: 14px 28px;
        font-size: 16px;
        border-radius: 8px;
        text-decoration: none;
        margin: 8px 0;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .btn:hover {
        background: #cc7700;
    }

    /* Hidden options */
    .options {
        display: none;
        margin-top: 20px;
    }

    /* Right bookshelf image */
    .bookshelf {
        flex: 1.2;
        background: url("images/image.jpg") no-repeat center center;
        background-size: cover;
        border-radius: 0 0 0 80px;
        min-height: 100vh;
    }

    /* Logo */
    .logo {
        position: absolute;
        top: 20px;
        left: 30px;
        z-index: 2;
    }
    .logo img {
        height: 60px;
        width: auto;
    }

    /* ✅ Responsive layout for mobile screens */
    @media (max-width: 768px) {
        body {
            background: #fff8ef;
        }

        .wrapper {
            flex-direction: column-reverse;
            justify-content: center;
            align-items: center;
            min-height: auto;
        }

        .bookshelf {
            width: 100%;
            min-height: 220px;
            border-radius: 0;
            background-position: center top;
            background-size: cover;
        }

        .content {
            text-align: center;
            padding: 40px 20px;
        }

        .content h1 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .content p {
            font-size: 16px;
            max-width: 90%;
            margin: 0 auto 25px;
        }

        .btn {
            width: 80%;
            font-size: 16px;
        }

        nav {
            flex-direction: column;
            align-items: center;
            padding: 10px;
        }

        nav a {
            margin: 6px 0;
            font-size: 16px;
        }

        .logo img {
            height: 45px;
        }
    }
</style>

</head> <body> <!-- Logo --> <div class="logo"> <img src="images/logo.jpg" alt="Logo"> </div>
<!-- Navigation -->
<nav>
    <a href="welcome.php">Home</a>
    <a href="view_books.php">Books</a>
    <a href="login.php?role=user">User Login</a>
    <a href="login.php?role=admin">Admin Login</a>
    <a href="register.php">Register</a>
</nav>

<!-- Page content -->
<div class="wrapper">
    <div class="content">
        <h1>Welcome to Swapify</h1>
        <p>Swapify is an online library and book exchange system. 
        Easily share, borrow, and discover new books within your community.</p>
        
        <!-- Learn More Button -->
        <a id="learnMoreBtn" class="btn">Learn more</a>
        
        <!-- Hidden About/Contact Options -->
        <div class="options" id="optionsBox">
            <a class="btn" href="about.php">About Us</a>
            <a class="btn" href="contact.php">Contact</a>
            <a class="btn" href="faq.php">FAQ</a>
            <a class="btn" href="help.php">Help</a>
        </div>
    </div>

    <div class="bookshelf"></div>
</div>

<script>
    // Toggle visibility when Learn More is clicked
    document.getElementById("learnMoreBtn").addEventListener("click", function() {
        var options = document.getElementById("optionsBox");
        options.style.display = (options.style.display === "block") ? "none" : "block";
    });
</script>

<?php include 'footer.php'; ?>

</body> </html>
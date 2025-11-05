<style>
.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 20px;
  background: none;
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 10px;
}

.logo-container img {
  height: 40px;
  width: auto;
}

.site-title {
  font-weight: 700;
  font-size: 18px;
  margin: 0;
}

.nav {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 14px;
  align-items: center;
}

.nav a {
  text-decoration: none;
  color: #333;
  padding: 6px 8px;
  font-weight: 600;
}

.nav a.active {
  text-decoration: underline;
}
</style>

<header class="header">
 


  <!-- navigation -->
  <nav>
    <ul class="nav">
      <li><a href="index.php" class="<?php echo $current=='index.php' ? 'active' : ''; ?>">Home</a></li>
      <li><a href="about.php" class="<?php echo $current=='about.php' ? 'active' : ''; ?>">About</a></li>
      <li><a href="books.php" class="<?php echo $current=='view_books.php' ? 'active' : ''; ?>">Books</a></li>
      <li><a href="contact.php" class="<?php echo $current=='contact.php' ? 'active' : ''; ?>">Contact</a></li>

      <?php if (isset($_SESSION['username'])): ?>
        <li><a href="myaccount.php" class="<?php echo $current=='myaccount.php' ? 'active' : ''; ?>">My Account</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php" class="<?php echo $current=='login.php' ? 'active' : ''; ?>">Login</a></li>
        <li><a href="register.php" class="<?php echo $current=='register.php' ? 'active' : ''; ?>">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

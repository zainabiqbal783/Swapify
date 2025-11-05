<?php
session_start();
session_destroy();
header("Location: welcome.php");  // Redirect to welcome screen
exit();

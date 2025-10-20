<?php
// index.php - FORCE LOGOUT AND REDIRECT
session_start();
// Hancurkan session sepenuhnya
session_unset();
session_destroy();
session_write_close();
setcookie(session_name(), '', 0, '/');
session_regenerate_id(true);

// Redirect ke login
header("Location: pages/login.php");
exit();
?>
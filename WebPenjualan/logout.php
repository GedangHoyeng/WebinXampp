<?php
// Inisialisasi session
session_start();
 
// Unset semua session variables
$_SESSION = array();
 
// Hancurkan session
session_destroy();
 
// Redirect ke halaman utama
header("location: index.php");
exit;
?>
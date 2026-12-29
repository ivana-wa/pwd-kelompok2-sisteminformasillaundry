<?php 
// auth.php - Penjaga halaman: pengguna wajib sudah login 
// Pasang dengan: require_once "auth.php";  di baris pertama halaman. 
if (session_status() === PHP_SESSION_NONE) { 
session_start(); 
} 
  
if (!isset($_SESSION["user_id"])) { 
header("Location: login.php?status=harus_login"); 
exit; 
} 

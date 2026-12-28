<?php 
// logout.php - Mengakhiri session pengguna 
session_start(); 
  
// Hanya boleh lewat POST (tombol Logout) 
if ($_SERVER["REQUEST_METHOD"] !== "POST") { 
header("Location: dashboard.php"); 
exit; 
} 
  
// 1. Kosongkan data session 
$_SESSION = []; 
  
// 2. Hapus cookie session di browser 
if (ini_get("session.use_cookies")) { 
$p = session_get_cookie_params(); 
setcookie( 
session_name(), 
"", 
time() - 42000, 
$p["path"], 
$p["domain"], 
$p["secure"], 
$p["httponly"] 
); 
} 
  
// 3. Hancurkan session di server 
session_destroy(); 
header("Location: login.php?status=logout");  
exit; 

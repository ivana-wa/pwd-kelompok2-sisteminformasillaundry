<?php 
// login.php - Form login 
session_start(); 
  
// Jika sudah login, langsung ke halaman data 
if (isset($_SESSION["user_id"])) { 
header("Location: dashboard.php"); 
exit; 
} 
  
// Pesan kesalahan dari proses_login.php (hanya tampil sekali) 
$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : ""; 
unset($_SESSION["login_error"]); 

$status = isset($_GET["status"]) ? $_GET["status"] : "";  
?> 
<!DOCTYPE html> 
<html lang="id"> 
    <head> 
        <meta charset="UTF-8"> 
        <title>Login</title> 
        <style> 
        body { font-family: Arial, sans-serif; margin: 40px; } 
        h1 { color: #1f3864; } 
        label { display: block; margin-top: 12px; } 
        input { padding: 6px; width: 260px; } 
        button { margin-top: 16px; padding: 6px 16px; } 
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; 
        padding: 10px; width: 400px; } 
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; 
        padding: 10px; width: 400px; } 
        </style> 
        </head> 
        <body> 
            <h1>Login</h1> 
            
            <?php if ($error !== "") { ?> 
            <p class="gagal"><?php echo htmlspecialchars($error); ?></p> 
            <?php } elseif ($status === "logout") { ?> 
            <p class="sukses">Anda berhasil logout.</p> 
            <?php } elseif ($status === "harus_login") { ?> 
            <p class="gagal">Silakan login terlebih dahulu.</p> 
            <?php } ?> 
            <form action="proses_login.php" method="post"> 
                <label for="username">Username</label> 
                <input type="text" id="username" name="username" maxlength="50" required autofocus>
                <label for="password">Password</label> 
                <input type="password" id="password" name="password" maxlength="100" required>  
                <button type="submit" name="login">Login</button>  
            </form> 
            </body> 
            </html> 

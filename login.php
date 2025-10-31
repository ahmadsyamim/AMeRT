<?php
include('config.php');
include('sessionadmin.php'); // session_start() is in here

// Redirect if already logged in
redirectIfLoggedIn();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) 
{
    $username = $connect->real_escape_string($_POST['username']);
    $password = $_POST['password']; // raw password for password_verify()
    
    // ✅ Step 1: Get admin by username only
    $sql = "SELECT * FROM admin WHERE admin_username = '$username'";
    $result = $connect->query($sql);
    
    if ($result && $result->num_rows > 0) 
    {
        $admin = $result->fetch_assoc();

        // ✅ Step 2: Verify hashed password
        if (password_verify($password, $admin['admin_password'])) 
        {
            setAdminSession($admin);
            header('Location: admin.php');
            exit();
        } 
        else 
        {
            setSessionMessage('Invalid username or password!');
        }
    } 
    else 
    {
        setSessionMessage('Invalid username or password!');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title;?> - Admin Login</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { font-family: 'Inter', sans-serif; }

    .btn-green { background-color: #16B981; }
    .btn-green:hover { background-color: #059669; }

    .btn-blue { background-color: #1E3A8A; }
    .btn-blue:hover { background-color: #1E40AF; }

    /* Liquid glass effect (same as staff) */
    .liquid-glass {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
    }
</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-green-950 to-green-700 text-gray-800 font-[Inter]">
  <div class="backdrop-blur-md bg-white/10 border border-white/20 shadow-2xl rounded-2xl p-10 w-full max-w-md">
    <div class="flex flex-col items-center mb-8">
	<a href="index.php" class="inline-flex items-center justify-center space-x-3">
      <img src="logo.jpg" alt="Logo" class="w-12 h-12 rounded-full border border-white/30 shadow-md">
      <h1 class="text-2xl font-bold text-emerald-300 tracking-wide">AMeRT Admin Login</h1>
    </a>
	<!--
      <img src="logo.jpg" alt="Logo" class="w-14 h-14 mb-3 rounded-full shadow-md">
      <h1 class="text-2xl font-bold text-green-200">AMeRT Admin Login</h1>
	  -->
    </div>

    <?php $message = getSessionMessage(); if ($message): ?>
      <div class="bg-green-100/20 border border-green-400 text-green-100 px-4 py-3 rounded relative mb-6 text-center" role="alert">
        <span class="block sm:inline"><?php echo $message; ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label for="username" class="block text-sm font-medium text-green-100 mb-1">Username</label>
        <input type="text" id="username" name="username" placeholder="Your username"
          class="w-full p-3 bg-white/10 border border-white/30 text-white rounded-lg placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-green-100 mb-1">Password</label>
        <input type="password" id="password" name="password" placeholder="Your password"
          class="w-full p-3 bg-white/10 border border-white/30 text-white rounded-lg placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-400" required>
      </div>

      <!-- Login button -->
      <button type="submit" name="login"
        class="w-full bg-gradient-to-r from-green-600 to-green-500 hover:from-green-500 hover:to-green-400 text-white font-bold py-3 px-6 rounded-lg transition">
        Login
      </button>

      <!-- ✅ Register button -->
      <a href="register.php" 
        class="block text-center w-full mt-3 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold py-3 px-6 rounded-lg transition">
        Create Admin Account
      </a>
    </form>

    <p class="text-center text-green-200 mt-6 text-sm">© 2025 AMeRT. All rights reserved.</p>
  </div>
</body>
</html>

<?php
include('config.php');
include('sessionstaff.php');

// Redirect if already logged in
redirectIfStaffLoggedIn();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) 
{
    $username = $connect->real_escape_string($_POST['username']);
    $password = $_POST['password']; // raw input for password_verify()
    
    // ✅ Step 1: Get staff by IC only
    $sql = "SELECT * FROM staff WHERE staff_ic = '$username'";
    $result = $connect->query($sql);

    if ($result === false) 
    {
        setSessionMessage('Database error: ' . $connect->error);
        header('Location: login_staff.php');
        exit();
    }
    
    // ✅ Step 2: Check if user exists
    if ($result->num_rows > 0) 
    {
        $staff = $result->fetch_assoc();

        // ✅ Step 3: Verify hashed password
        if (password_verify($password, $staff['staff_password'])) 
        {
            // Correct password → create session
            setStaffSession($staff);

            if ($staff['staff_dept'] === 'admin') 
            {
                header('Location: admin_staff.php');
            } 
            elseif ($staff['staff_dept'] === 'weight') 
            {
                header('Location: staff.php');
            }
            exit();
        } 
        else 
        {
            // Password incorrect
            setSessionMessage('Invalid IC number or password!');
        }
    } 
    else 
    {
        // User not found
        setSessionMessage('Invalid IC number or password!');
    }

    header('Location: login_staff.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title;?> - Staff Login</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #052e16 0%, #064e3b 50%, #0d9488 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .glass-card {
    position: relative;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0,0,0,0.25);
  }
  .glass-card::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 1rem;
    background: linear-gradient(145deg, rgba(16,185,129,0.15), rgba(13,148,136,0.1));
    z-index: -1;
  }
  .btn-green {
    background: linear-gradient(90deg, #16a34a, #059669);
    transition: all 0.3s ease;
  }
  .btn-green:hover {
    background: linear-gradient(90deg, #22c55e, #10b981);
    transform: scale(1.02);
  }
</style>
</head>
<body class="text-white">

<div class="glass-card w-full max-w-md rounded-2xl p-8">
  <header class="text-center mb-6">
    <a href="index.php" class="inline-flex items-center justify-center space-x-3">
      <img src="logo.jpg" alt="Logo" class="w-12 h-12 rounded-full border border-white/30 shadow-md">
      <h1 class="text-2xl font-bold text-emerald-300 tracking-wide">AMeRT Staff Login</h1>
    </a>
  </header>

  <?php $message = getSessionMessage(); if ($message): ?>
  <div class="bg-emerald-100/20 border border-emerald-300/30 text-emerald-100 px-4 py-3 rounded mb-6 text-center">
    <span><?php echo $message; ?></span>
  </div>
  <?php endif; ?>

  <form method="POST" class="space-y-6">
    <div>
      <label for="username" class="block text-sm font-medium text-emerald-200 mb-1">IC Number</label>
      <input type="text" id="username" name="username"
        class="w-full p-3 rounded-lg bg-white/10 border border-white/20 focus:ring-2 focus:ring-emerald-400 focus:outline-none text-white placeholder-gray-300"
        placeholder="Your IC number" required>
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-emerald-200 mb-1">Password</label>
      <input type="password" id="password" name="password"
        class="w-full p-3 rounded-lg bg-white/10 border border-white/20 focus:ring-2 focus:ring-emerald-400 focus:outline-none text-white placeholder-gray-300"
        placeholder="••••••••" required>
    </div>

    <button type="submit" name="login" class="w-full btn-green text-white font-bold py-3 px-6 rounded-lg">
      Login
    </button>
  </form>

  <footer class="mt-6 text-center text-sm text-emerald-200/70">
    © <?php echo date('Y'); ?> AMeRT. All rights reserved.
  </footer>
</div>

</body>
</html>

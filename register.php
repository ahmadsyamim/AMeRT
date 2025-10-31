<?php
include('config.php');

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) 
{
    header('Location: admin.php');
    exit();
}

// Handle admin account creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) 
{
    $name = $connect->real_escape_string($_POST['admin_name']);
    $username = $connect->real_escape_string($_POST['admin_username']);
    $email = $connect->real_escape_string($_POST['admin_email']);
    $password = $_POST['admin_password']; // raw input, no escaping needed for hashing
    $confirm_password = $_POST['confirm_password'];
    
    // Check if passwords match
    if ($password !== $confirm_password) 
	{
        $_SESSION['message'] = 'Passwords do not match!';
    } 
	else 
	{
        // Check if username or email already exists
        $check_sql = "SELECT * FROM admin WHERE admin_username = '$username' OR admin_email = '$email'";
        $check_result = $connect->query($check_sql);
        
        if ($check_result->num_rows > 0) 
		{
            $_SESSION['message'] = 'Username or email already exists!';
        } 
		else 
		{
            // ✅ Securely hash the password before saving
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new admin account with hashed password
            $sql = "INSERT INTO admin (admin_name, admin_username, admin_password, admin_email) 
                    VALUES ('$name', '$username', '$hashedPassword', '$email')";
            
            if ($connect->query($sql)) 
			{
                $_SESSION['message'] = 'Admin account created successfully! You can now login.';
                header('Location: login.php');
                exit();
            } 
			else 
			{
                $_SESSION['message'] = 'Error creating admin account: ' . $connect->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title;?> - Register</title>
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
	
	 /* dropdown menu styles */
    .dropdown { position: relative; display: inline-block; }
    .dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: white;
        min-width: 200px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        border-radius: 0.5rem;
        overflow: hidden;
    }
	
    .dropdown-content a {
        color: #374151;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        transition: background-color 0.2s;
    }
	
    .dropdown-content a:hover {
        background-color: #f3f4f6;
    }
	
    .dropdown:hover .dropdown-content { display: block; }
    
    /* print Styles */
    @media print 
    {
        .no-print { display: none !important; }
        .printable-area { display: block !important; }
        body { font-size: 12pt; background: white; color: black; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background-color: #f2f2f2 !important; }
    }
</style>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="container mx-auto p-4 md:p-8">
    <header class="flex flex-wrap justify-between items-center bg-white p-4 rounded-xl shadow-lg mb-8">
    <a href="index.php" class="flex items-center">
        <img src="logo.jpg" alt="Logo" class="w-10 h-10 mr-3 rounded-full">
        <h1 class="text-2xl font-bold text-green-500">AMeRT - Admin Registration</h1>
    </a>

    <!-- Mobile Menu Button -->
    <button class="md:hidden bg-blue-600 text-white px-4 py-2 rounded-lg mt-2 md:mt-0" onclick="toggleMenu()">☰ Menu</button>

    <!-- ✅ Responsive Navbar -->
		<nav id="mobile-menu" class="mobile-menu w-full md:w-auto mt-4 md:mt-0 hidden md:flex md:items-center md:space-x-4">
			<a href="index.php" class="px-4 py-2 rounded-lg hover:bg-green-100 <?php echo isActivePage('index.php'); ?>">Home</a>
			<a href="login_staff.php" class="px-4 py-2 rounded-lg hover:bg-green-100 <?php echo isActivePage('login_staff.php'); ?>">Staff Portal</a>
			<a href="customer.php" class="px-4 py-2 rounded-lg hover:bg-green-100 <?php echo isActivePage('customer.php'); ?>">Customer Portal</a>
			<a href="admin.php" class="px-4 py-2 rounded-lg hover:bg-green-100 <?php echo isActivePage('admin.php'); ?>">Admin Dashboard</a>

			<!-- ✅ Show dropdown if admin logged in -->
			<?php if (isset($_SESSION['admin_name'])): ?>
				<div class="dropdown">
					<a href="#" class="nav-link px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold flex items-center">
						Hi, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
						<i class="fas fa-chevron-down ml-2 text-xs"></i>
					</a>
					<div class="dropdown-content">
						<a href="edit_profile.php" class="px-4 py-2">Edit Profile</a>
						<a href="reset_password.php" class="px-4 py-2">Reset Password</a>
						<a href="register.php" class="px-4 py-2">New Admin</a>
						<a href="reports.php" class="px-4 py-2">Reports</a>
						<a href="logout.php" class="px-4 py-2 text-red-600 font-semibold">Logout</a>
					</div>
				</div>
				
			<?php else: ?>
				<!-- If not logged in, show Admin Login -->
				<a href="login.php" class="px-4 py-2 rounded-lg hover:bg-green-100 <?php echo isActivePage('login.php'); ?>">Admin Login</a>
			<?php endif; ?>
		</nav>
</header>

<!-- JS -->
<script>
function toggleMenu() 
{
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
    menu.classList.toggle('block');
}
</script>


<!-- ✅ Mobile menu toggle JS -->
<script>
function toggleMenu() 
{
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
    menu.classList.toggle('block');
}
</script>


    <main class="max-w-md mx-auto">
        <!-- Create Admin Account Form -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold text-blue-800 mb-6 border-b pb-2">Create Admin Account</h2>
            
             <?php if (isset($_SESSION['message']) &&  $_SESSION['message']): ?>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label for="admin_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="admin_name" name="admin_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="admin_username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" id="admin_username" name="admin_username" class="w-full p-3 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="admin_email" name="admin_email" class="w-full p-3 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="admin_password" name="admin_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
                </div>
                
                <button type="submit" name="create_admin" class="w-full btn-blue text-white font-bold py-3 px-6 rounded-lg transition">Create Admin Account</button>
                
                <div class="text-center mt-4">
                    <p class="text-gray-600">Already have an account?</p>
                    <a href="login.php" class="inline-block mt-2 btn-green text-white font-bold py-2 px-6 rounded-lg transition">Login</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>

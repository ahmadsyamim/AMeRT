<?php
include('config.php');
include('sessionstaff.php');

// Ensure user is logged in
if (!isStaffLoggedIn()) 
{
    header('Location: login_staff.php');
    exit();
}

// Get logged-in staff ID
$staff_id = $_SESSION['staff_id'];
$message = '';

// Handle password update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) 
{
    $current_password = $connect->real_escape_string($_POST['current_password']);
    $new_password = $connect->real_escape_string($_POST['new_password']);
    $confirm_password = $connect->real_escape_string($_POST['confirm_password']);

    // Fetch current hashed password
    $sql = "SELECT staff_password FROM staff WHERE staff_id = $staff_id";
    $result = $connect->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) 
    {
        $message = "Error: Staff not found.";
    } 
    else if (!password_verify($current_password, $row['staff_password'])) 
    {
        $message = "❌ Current password is incorrect.";
    } 
    else if ($new_password !== $confirm_password) 
    {
        $message = "❌ New passwords do not match.";
    } 
    else 
    {
        // Hash and update password
        $hashed_new = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE staff SET staff_password='$hashed_new' WHERE staff_id=$staff_id";

        if ($connect->query($update_sql)) 
        {
            $message = "✅ Password updated successfully!";
        } 
        else 
        {
            $message = "❌ Error updating password: " . $connect->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - Staff</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { font-family: 'Inter', sans-serif; }
    .btn-green { background-color: #16B981; }
    .btn-green:hover { background-color: #059669; }
    .btn-red { background-color: #EF4444; }
    .btn-red:hover { background-color: #DC2626; }
</style>
</head>
<body class="bg-gray-50 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Reset Password</h2>

    <?php if (!empty($message)): ?>
        <div class="mb-4 p-3 rounded-lg text-center 
            <?php echo (str_contains($message, '✅') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
            <input type="password" id="current_password" name="current_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
            <input type="password" id="new_password" name="new_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-6">
            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
        </div>

        <div class="flex justify-between">
            <a href="staff.php" class="btn-red text-white font-semibold py-2 px-4 rounded-lg">Cancel</a>
            <button type="submit" name="update_password" class="btn-green text-white font-semibold py-2 px-4 rounded-lg">Update Password</button>
        </div>
    </form>
</div>

</body>
</html>

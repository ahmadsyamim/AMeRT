<?php
// admin.php
include('config.php');
requireAdminAuth();

// ========================= REPORT GENERATION (kept) =========================
// [Previous PHP code remains unchanged until the HTML section]
$report_data = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_report']))
{
    $start_date = $connect->real_escape_string($_POST['start_date']);
    $end_date   = $connect->real_escape_string($_POST['end_date']);
    $report_type = $connect->real_escape_string($_POST['report_type']);

    if ($report_type === 'sales')
    {
        // sales report
        $sql = "SELECT rt.transaction_date, c.customer_name, c.customer_ic, 
                       GROUP_CONCAT(CONCAT(ti.weight, 'kg ', it.type_name) SEPARATOR ', ') as items
                FROM recycling_transactions rt
                JOIN customer c ON rt.customer_id = c.customer_id
                JOIN transaction_items ti ON rt.transaction_id = ti.transaction_id
                JOIN item_types it ON ti.type_id = it.type_id
                WHERE rt.transaction_date BETWEEN '$start_date' AND '$end_date'
                GROUP BY rt.transaction_id
                ORDER BY rt.transaction_date DESC";
    }
    else
    { 
        // customers report
        $sql = "SELECT c.customer_name, c.customer_ic, c.customer_phone,
                       COUNT(rt.transaction_id) as total_transactions,
                       SUM(rt.total_amount) as total_spent,
                       MAX(rt.transaction_date) as last_transaction
                FROM customer c
                LEFT JOIN recycling_transactions rt ON c.customer_id = rt.customer_id
                WHERE (rt.transaction_date BETWEEN '$start_date' AND '$end_date' OR rt.transaction_date IS NULL)
                GROUP BY c.customer_id
                ORDER BY total_spent DESC";
    }

    $result = $connect->query($sql);
    while ($row = $result->fetch_assoc())
    {
        $report_data[] = $row;
    }
}

// ========================= DASHBOARD STATS (kept) =========================
$stats = [];

$sql = "SELECT COUNT(*) as total_customers FROM customer";
$result = $connect->query($sql);
$stats['total_customers'] = $result->fetch_assoc()['total_customers'];

$sql = "SELECT COUNT(*) as total_product FROM item_types";
$result = $connect->query($sql);
$stats['total_product'] = $result->fetch_assoc()['total_product'];

$sql = "SELECT COUNT(*) as total_staff FROM staff";
$result = $connect->query($sql);
$stats['total_staff'] = $result->fetch_assoc()['total_staff'];

$sql = "SELECT COUNT(*) as total_transactions FROM recycling_transactions WHERE transaction_date = CURDATE()";
$result = $connect->query($sql);
$stats['today_transactions'] = $result->fetch_assoc()['total_transactions'];

$sql = "SELECT SUM(total_amount) as total_revenue FROM recycling_transactions WHERE transaction_date = CURDATE()";
$result = $connect->query($sql);
$stats['today_revenue'] = $result->fetch_assoc()['total_revenue'] ?? 0;

// ========================= CRUD (kept) =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    // Create Customer
    if (isset($_POST['create_customer']))
    {
        $name    = $connect->real_escape_string($_POST['customer_name']);
        $ic      = $connect->real_escape_string($_POST['customer_ic']);
        $phone   = $connect->real_escape_string($_POST['customer_phone']);
        $address = $connect->real_escape_string($_POST['customer_address']);

        $sql = "INSERT INTO customer (customer_name, customer_ic, customer_phone, customer_address) 
                VALUES ('$name', '$ic', '$phone', '$address')";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Customer created successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error creating customer: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Update Customer
    if (isset($_POST['update_customer']))
    {
        $id      = $connect->real_escape_string($_POST['customer_id']);
        $name    = $connect->real_escape_string($_POST['customer_name']);
        $ic      = $connect->real_escape_string($_POST['customer_ic']);
        $phone   = $connect->real_escape_string($_POST['customer_phone']);
        $address = $connect->real_escape_string($_POST['customer_address']);

        $sql = "UPDATE customer 
                SET customer_name='$name', customer_ic='$ic', customer_phone='$phone', customer_address='$address'
                WHERE customer_id=$id";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Customer updated successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error updating customer: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Delete Customer
    if (isset($_POST['delete_customer']))
    {
        $id  = $connect->real_escape_string($_POST['customer_id']);
        $sql = "DELETE FROM customer WHERE customer_id=$id";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Customer deleted successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error deleting customer: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Create Staff (hash)
    if (isset($_POST['create_staff']))
    {
        $name  = $connect->real_escape_string($_POST['staff_name']);
        $dept  = $connect->real_escape_string($_POST['staff_dept']);
        $ic    = $connect->real_escape_string($_POST['staff_ic']);
        $pwraw = $connect->real_escape_string($_POST['staff_password']);

        $hashed_password = password_hash($pwraw, PASSWORD_DEFAULT);

        $sql = "INSERT INTO staff (staff_name, staff_ic, staff_dept, staff_password) 
                VALUES ('$name', '$ic', '$dept', '$hashed_password')";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Staff created successfully (password hashed)!';
        }
        else
        {
            $_SESSION['message'] = 'Error creating staff: ' . $connect->error;
        }

        header('Location: admin.php');
        exit();
    }

    // Update Staff
    if (isset($_POST['update_staff']))
    {
        $id   = isset($_POST['staff_id']) ? (int) $_POST['staff_id'] : 0;
        $name = $connect->real_escape_string($_POST['staff_name']);
        $dept = $connect->real_escape_string($_POST['staff_dept']);
        $ic   = $connect->real_escape_string($_POST['staff_ic']);
        $pwraw = isset($_POST['staff_password']) ? trim($_POST['staff_password']) : '';

        if ($id <= 0)
        {
            $_SESSION['message'] = 'Invalid staff ID.';
            header('Location: admin.php');
            exit();
        }

        if ($pwraw === '')
        {
            $sql = "UPDATE staff 
                    SET staff_name='$name', staff_ic='$ic', staff_dept='$dept'
                    WHERE staff_id=$id";
        }
        else
        {
            $hashed_password = password_hash($pwraw, PASSWORD_DEFAULT);
            $sql = "UPDATE staff 
                    SET staff_name='$name', staff_ic='$ic', staff_dept='$dept', staff_password='$hashed_password'
                    WHERE staff_id=$id";
        }

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Staff updated successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error updating staff: ' . $connect->error;
        }

        header('Location: admin.php');
        exit();
    }

    // Delete Staff
    if (isset($_POST['delete_staff']))
    {
        $id  = $connect->real_escape_string($_POST['staff_id']);
        $sql = "DELETE FROM staff WHERE staff_id=$id";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Staff deleted successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error deleting staff: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Create Product
    if (isset($_POST['create_product']))
    {
        $type  = $connect->real_escape_string($_POST['type_name']);
        $price = $connect->real_escape_string($_POST['price_per_kg']);

        $sql = "INSERT INTO item_types (type_name, price_per_kg) 
                VALUES ('$type', '$price')";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Product created successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error creating product: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Update Product
    if (isset($_POST['update_product']))
    {
        $id    = $connect->real_escape_string($_POST['type_id']);
        $type  = $connect->real_escape_string($_POST['type_name']);
        $price = $connect->real_escape_string($_POST['price_per_kg']);

        $sql = "UPDATE item_types 
                SET type_name='$type', price_per_kg='$price'
                WHERE type_id=$id";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Product updated successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error updating product: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }

    // Delete Product
    if (isset($_POST['delete_product']))
    {
        $id  = $connect->real_escape_string($_POST['type_id']);
        $sql = "DELETE FROM item_types WHERE type_id=$id";

        if ($connect->query($sql))
        {
            $_SESSION['message'] = 'Product deleted successfully!';
        }
        else
        {
            $_SESSION['message'] = 'Error deleting product: ' . $connect->error;
        }
        header('Location: admin.php');
        exit();
    }
}

// ========================= LOAD TABLES (kept) =========================

// ADD AND SEARCH customer
$customers = [];
$searchTerm = '';

if (isset($_GET['search_customer']) && $_GET['search_customer'] !== '')
{
    $searchTerm = $connect->real_escape_string($_GET['search_customer']);
    $sql = "
        SELECT * FROM customer 
        WHERE customer_name LIKE '%$searchTerm%'
           OR customer_ic LIKE '%$searchTerm%'
           OR customer_phone LIKE '%$searchTerm%'
           OR customer_address LIKE '%$searchTerm%'
        ORDER BY customer_id DESC
    ";
}
else
{
    $sql = "SELECT * FROM customer ORDER BY customer_id DESC";
}

$result = $connect->query($sql);

if ($result && $result->num_rows > 0)
{
    while ($row = $result->fetch_assoc())
    {
        $customers[] = $row;
    }
}

// ADD AND SEARCH STAFF 
$staff_members = [];
$searchStaff = '';

if (isset($_GET['search_staff']) && $_GET['search_staff'] !== '')
{
    $searchStaff = $connect->real_escape_string($_GET['search_staff']);
    $sql = "
        SELECT * FROM staff 
        WHERE staff_name LIKE '%$searchStaff%'
           OR staff_ic LIKE '%$searchStaff%'
           OR staff_dept LIKE '%$searchStaff%'
        ORDER BY staff_id DESC
    ";
}
else
{
    $sql = "SELECT * FROM staff ORDER BY staff_id DESC";
}

$result = $connect->query($sql);

if ($result && $result->num_rows > 0)
{
    while ($row = $result->fetch_assoc())
    {
        $staff_members[] = $row;
    }
}

// ADD AND SEARCH PRODUCT
// ✅ LOAD AND SEARCH PRODUCTS
$product_list = [];
$searchProduct = '';

if (isset($_GET['search_product']) && $_GET['search_product'] !== '')
{
    $searchProduct = $connect->real_escape_string($_GET['search_product']);
    $sql = "
        SELECT * FROM item_types 
        WHERE type_name LIKE '%$searchProduct%'
           OR price_per_kg LIKE '%$searchProduct%'
        ORDER BY type_id DESC
    ";
}
else
{
    $sql = "SELECT * FROM item_types ORDER BY type_id DESC";
}

$result = $connect->query($sql);

if ($result && $result->num_rows > 0)
{
    while ($row = $result->fetch_assoc())
    {
        $product_list[] = $row;
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($title) ? $title : 'AMeRT'; ?> - Admin Dashboard</title>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { font-family: 'Inter', sans-serif; }
    .btn-green { background-color: #16B981; }
    .btn-green:hover { background-color: #059669; }
    .btn-blue { background-color: #1E3A8A; }
    .btn-blue:hover { background-color: #1E40AF; }
    .btn-red { background-color: #EF4444; }
    .btn-red:hover { background-color: #DC2626; }
    .btn-yellow { background-color: #F59E0B; }
    .btn-yellow:hover { background-color: #D97706; }

    /* collapsible */
    .section-content { display: none; }
    .section-content.active { display: block; }

    /* print */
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

    <!-- HEADER / NAV (kept) -->
    <header class="flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-xl shadow-lg mb-8">
        <div class="flex justify-between items-center w-full md:w-auto">
            <a href="index.php" class="flex items-center">
                <img src="logo.jpg" alt="Logo" class="w-10 h-10 mr-3 rounded-full">
                <h1 class="text-2xl font-bold text-green-500">AMeRT - Admin Dashboard</h1>
            </a>
            <button onclick="toggleMenu()" class="md:hidden p-2 rounded-lg hover:bg-green-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16 M4 12h16 M4 18h16"></path>
                </svg>
            </button>
        </div>
        <nav id="mobile-menu" class="mobile-menu md:ml-4 w-full md:w-auto mt-4 md:mt-0 hidden md:block">
            <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full">
                <a href="index.php" class="nav-link px-4 py-2 rounded-lg">Home</a>
                <a href="login_staff.php" class="nav-link px-4 py-2 rounded-lg">Staff Portal</a>
                <a href="customer.php" class="nav-link px-4 py-2 rounded-lg">Customer Portal</a>
                <a href="admin.php" class="nav-link px-4 py-2 rounded-lg bg-green-100">Admin Dashboard</a>

                <!-- Admin Dropdown Menu -->
                <div class="relative">
					<button 
						id="dropdownToggle" 
						class="nav-link px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold flex items-center focus:outline-none"
						onclick="toggleDropdownMenu()"
					>
						Hi, <?php echo $_SESSION['admin_name']; ?><i class="fas fa-chevron-down ml-2 text-xs"></i>
					</button>
					<div id="dropdownMenu" class="absolute right-0 mt-2 bg-white shadow rounded hidden z-50">
						<a href="edit_profile.php" class="block px-4 py-2 hover:bg-gray-100">Edit Profile</a>
						<a href="reset_password.php" class="block px-4 py-2 hover:bg-gray-100">Reset Password</a>
						<a href="reports.php" class="block px-4 py-2 hover:bg-gray-100">Reports</a>
						<a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>
					</div>
				</div>
            </div>
        </nav>
    </header>
	
    <!-- FLASH MSG -->
    <?php if (isset($_SESSION['message']) &&  $_SESSION['message']) : ?>
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></span>
        </div>
    <?php endif; ?>

    <!-- DASHBOARD OVERVIEW -->
    <div class="bg-white p-6 rounded-xl shadow-2xl mb-8">
        <h2 class="text-2xl font-bold text-blue-800 mb-4 border-b pb-2">Dashboard Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-center">
            <div class="bg-blue-300 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-blue-700">Total Customers</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $stats['total_customers']; ?></p>
            </div>
            <div class="bg-green-300 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-green-700">Today's Transactions</h3>
                <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $stats['today_transactions']; ?></p>
            </div>
            <div class="bg-yellow-300 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-yellow-700">Today's Revenue</h3>
                <p class="text-3xl font-bold text-yellow-600 mt-2">
                    <?php 
                        if (!function_exists('formatCurrency')) 
                        {
                            function formatCurrency($v) { return 'RM ' . number_format((float)$v, 2); }
                        }
                        echo formatCurrency($stats['today_revenue']); 
                    ?>
                </p>
            </div>
        </div>
    </div>

    <!-- COLLAPSIBLE MANAGEMENT SECTIONS -->

    <!-- CUSTOMER MANAGEMENT -->
    <div class="bg-white rounded-xl shadow-2xl mb-6">
        <button 
            class="w-full flex justify-between items-center px-4 py-3 bg-blue-600 text-white font-semibold rounded-t-xl"
            onclick="toggleSection('custSection')">
            <span>Customer Management</span>
            <i class="fas fa-chevron-down"></i>
        </button>

        <div id="custSection" class="section-content active p-6">
            <!-- Create Customer (inline) -->
            <div class="mb-6 bg-blue-50 p-4 rounded-lg">
                <h3 class="text-xl font-semibold text-blue-700 mb-3">Add New Customer</h3>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="customer_name" name="customer_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="customer_ic" class="block text-sm font-medium text-gray-700 mb-1">IC Number</label>
                        <input type="text" id="customer_ic" name="customer_ic" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" id="customer_phone" name="customer_phone" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <input type="text" id="customer_address" name="customer_address" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="create_customer" class="w-full btn-green text-white font-bold py-3 px-6 rounded-lg transition">Add Customer</button>
                    </div>
                </form>
            </div>

            <!-- Table (scrollable) -->
            <h3 class="text-xl font-semibold mb-3">All Customers: <u><?php echo $stats['total_customers']; ?></u></h3>
			<!-- ✅ Search Form Customer -->
			<form method="GET" class="p-4 rounded-xl mb-6 flex items-center space-x-3">
				<input 
					type="text" 
					name="search_customer"
					value="<?php echo isset($_GET['search_customer']) ? htmlspecialchars($_GET['search_customer']) : ''; ?>"
					placeholder="Search Customer"
					class="w-auto p-3 border rounded-lg shadow-sm focus:ring focus:ring-blue-200">
				<button type="submit" class="btn-blue text-white font-bold py-3 px-6 rounded-lg transition">Search</button>
				<a href="admin.php#custSection" class="btn-yellow text-white font-bold py-3 px-6 rounded-lg transition">Clear</a>
			</form>
			
            <div class="overflow-x-auto max-h-[350px] overflow-y-auto border rounded-lg">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 sticky top-0">
                        <tr>
                            <th class="py-2 px-4">Name</th>
                            <th class="py-2 px-4">IC Number</th>
                            <th class="py-2 px-4">Phone</th>
                            <th class="py-2 px-4">Address</th>
                            <th class="py-2 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="customerBody">
                        <?php foreach ($customers as $customer) : ?>
                            <tr class="border-b">
                                <td class="py-2 px-4"><?php echo $customer['customer_name']; ?></td>
                                <td class="py-2 px-4"><?php echo $customer['customer_ic']; ?></td>
                                <td class="py-2 px-4"><?php echo $customer['customer_phone']; ?></td>
                                <td class="py-2 px-4"><?php echo $customer['customer_address']; ?></td>
                                <td class="py-2 px-4">
                                    <div class="flex space-x-2">
                                        <button 
                                            onclick="openEditCustomerModal(
                                                '<?php echo $customer['customer_id']; ?>', 
                                                '<?php echo htmlspecialchars(addslashes($customer['customer_name'])); ?>', 
                                                '<?php echo htmlspecialchars(addslashes($customer['customer_ic'])); ?>', 
                                                '<?php echo htmlspecialchars(addslashes($customer['customer_phone'])); ?>',
                                                '<?php echo htmlspecialchars(addslashes($customer['customer_address'])); ?>'
                                            )"
                                            class="btn-yellow text-white font-bold py-1 px-3 rounded">
                                            Edit
                                        </button>
                                        <form method="POST" onsubmit="return confirm('Delete this customer?');">
                                            <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id']; ?>">
                                            <button type="submit" name="delete_customer" class="btn-red text-white font-bold py-1 px-3 rounded">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- STAFF MANAGEMENT -->
    <div class="bg-white rounded-xl shadow-2xl mb-6">
        <button 
            class="w-full flex justify-between items-center px-4 py-3 bg-green-600 text-white font-semibold rounded-t-xl"
            onclick="toggleSection('staffSection')">
            <span>Staff Management</span>
            <i class="fas fa-chevron-down"></i>
        </button>

        <div id="staffSection" class="section-content active p-6">
            <!-- Create Staff (inline) -->
            <div class="mb-6 bg-blue-50 p-4 rounded-lg">
                <h3 class="text-xl font-semibold text-blue-700 mb-3">Add New Staff</h3>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="staff_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="staff_name" name="staff_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="staff_dept" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                        <select id="staff_dept" name="staff_dept" class="w-full p-3 border border-gray-300 rounded-lg" required>
                            <option value="" disabled selected>Select department</option>
                            <option value="admin">admin</option>
                            <option value="weight">weight</option>
                        </select>
                    </div>
                    <div>
                        <label for="staff_ic" class="block text-sm font-medium text-gray-700 mb-1">IC</label>
                        <input type="text" id="staff_ic" name="staff_ic" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="staff_password" class="block text-sm font-medium text-gray-700 mb-1">Create Password</label>
                        <input type="password" id="staff_password" name="staff_password" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="create_staff" class="w-full btn-green text-white font-bold py-3 px-6 rounded-lg transition">Add Staff</button>
                    </div>
                </form>
            </div>

            <!-- Table (scrollable) -->
            <h3 class="text-xl font-semibold mb-3">All Staff Members: <u><?php echo $stats['total_staff']; ?></u></h3>
			
			<!-- ✅ Search Form for Staff -->
			<form method="GET" class="p-4 rounded-xl mb-6 flex items-center space-x-3">
				<input 
					type="text" 
					name="search_staff"
					value="<?php echo isset($_GET['search_staff']) ? htmlspecialchars($_GET['search_staff']) : ''; ?>"
					placeholder="Search by name, IC, or department"
					class="w-auto p-3 border rounded-lg shadow-sm focus:ring focus:ring-blue-200">
				<button type="submit" class="btn-blue text-white font-bold py-3 px-6 rounded-lg transition">Search</button>
				<a href="admin.php#staffSection" class="btn-yellow text-white font-bold py-3 px-6 rounded-lg transition">Clear</a>
			</form>


            <div class="overflow-x-auto max-h-[350px] overflow-y-auto border rounded-lg">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 sticky top-0">
                        <tr>
                            <th class="py-2 px-4">Name</th>
                            <th class="py-2 px-4">IC</th>
                            <th class="py-2 px-4">Department</th>
                            <th class="py-2 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="staffBody">
                        <?php foreach ($staff_members as $staff) : ?>
                            <tr class="border-b">
                                <td class="py-2 px-4"><?php echo $staff['staff_name']; ?></td>
                                <td class="py-2 px-4"><?php echo $staff['staff_ic']; ?></td>
                                <td class="py-2 px-4"><?php echo $staff['staff_dept']; ?></td>
                                <td class="py-2 px-4">
                                    <div class="flex space-x-2">
                                        <button 
                                            onclick="openEditStaffModal(
                                                '<?php echo $staff['staff_id']; ?>',
                                                '<?php echo htmlspecialchars(addslashes($staff['staff_name'])); ?>',
                                                '<?php echo htmlspecialchars(addslashes($staff['staff_ic'])); ?>',
                                                '<?php echo htmlspecialchars(addslashes($staff['staff_dept'])); ?>'
                                            )"
                                            class="btn-yellow text-white font-bold py-1 px-3 rounded"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" onsubmit="return confirm('Delete this staff member?');">
                                            <input type="hidden" name="staff_id" value="<?php echo $staff['staff_id']; ?>">
                                            <button type="submit" name="delete_staff" class="btn-red text-white font-bold py-1 px-3 rounded">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- PRODUCT MANAGEMENT -->
    <div class="bg-white rounded-xl shadow-2xl mb-8">
        <button 
            class="w-full flex justify-between items-center px-4 py-3 bg-yellow-500 text-white font-semibold rounded-t-xl"
            onclick="toggleSection('productSection')">
            <span>Product Management</span>
            <i class="fas fa-chevron-down"></i>
        </button>

        <div id="productSection" class="section-content active p-6">
            <!-- Create Product (inline) -->
            <div class="mb-6 bg-blue-50 p-4 rounded-lg">
                <h3 class="text-xl font-semibold text-blue-700 mb-3">Add New Product</h3>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="type_name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                        <input type="text" id="type_name" name="type_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label for="price_per_kg" class="block text-sm font-medium text-gray-700 mb-1">Price/Kg</label>
                        <input type="number" step="0.01" id="price_per_kg" name="price_per_kg" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="create_product" class="w-full btn-green text-white font-bold py-3 px-6 rounded-lg transition">Add Product</button>
                    </div>
                </form>
            </div>

            <!-- Table (scrollable) -->
            <h3 class="text-xl font-semibold mb-3">All Product: <u><?php echo $stats['total_product']; ?></u></h3>
			
			<!-- ✅ Search Form for Product -->
			<form method="GET" class="p-4 rounded-xl mb-6 flex items-center space-x-3">
				<input 
					type="text" 
					name="search_product"
					value="<?php echo isset($_GET['search_product']) ? htmlspecialchars($_GET['search_product']) : ''; ?>"
					placeholder="Search by product name or price"
					class="w-auto p-3 border rounded-lg shadow-sm focus:ring focus:ring-blue-200"
				>
				<button type="submit" class="btn-blue text-white font-bold py-3 px-6 rounded-lg transition">Search</button>
				<a href="admin.php#productSection" class="btn-yellow text-white font-bold py-3 px-6 rounded-lg transition">Clear</a>
			</form>

			
            <div class="overflow-x-auto max-h-[350px] overflow-y-auto border rounded-lg">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-100 sticky top-0">
                        <tr>
                            <th class="py-2 px-4 text-center">Product</th>
                            <th class="py-2 px-4">Price (RM/kg)</th>
                            <th class="py-2 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productBody">
                        <?php foreach ($product_list as $product) : ?>
                            <tr class="border-b">
                                <td class="py-2 px-4 text-center"><?php echo $product['type_name']; ?></td>
                                <td class="py-2 px-4">RM <?php echo $product['price_per_kg']; ?></td>
                                <td class="py-2 px-4">
                                    <div class="flex space-x-2">
                                        <button 
                                            onclick="openEditProductModal(
                                                '<?php echo $product['type_id']; ?>',
                                                '<?php echo htmlspecialchars(addslashes($product['type_name'])); ?>',
                                                '<?php echo htmlspecialchars(addslashes($product['price_per_kg'])); ?>'
                                            )"
                                            class="btn-yellow text-white font-bold py-1 px-3 rounded"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="type_id" value="<?php echo $product['type_id']; ?>">
                                            <button type="submit" name="delete_product" class="btn-red text-white font-bold py-1 px-3 rounded">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<!-- ========================= MODALS (kept) ========================= -->
<!-- Edit Customer Modal -->
<div id="editCustomerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h3 class="text-xl font-semibold mb-4">Edit Customer</h3>
        <form method="POST" id="editCustomerForm">
            <input type="hidden" id="edit_customer_id" name="customer_id">
            <div class="mb-4">
                <label for="edit_customer_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="edit_customer_name" name="customer_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_customer_ic" class="block text-sm font-medium text-gray-700 mb-1">IC Number</label>
                <input type="text" id="edit_customer_ic" name="customer_ic" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="text" id="edit_customer_phone" name="customer_phone" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_customer_address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <input type="text" id="edit_customer_address" name="customer_address" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeEditCustomerModal()" class="bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">Cancel</button>
                <button type="submit" name="update_customer" class="btn-green text-white font-bold py-2 px-4 rounded">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h3 class="text-xl font-semibold mb-4">Edit Staff</h3>
        <form method="POST" id="editStaffForm">
            <input type="hidden" id="edit_staff_id" name="staff_id">
            <div class="mb-4">
                <label for="edit_staff_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="edit_staff_name" name="staff_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_staff_dept" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select id="edit_staff_dept" name="staff_dept" class="w-full p-3 border border-gray-300 rounded-lg" required>
                    <option value="admin">admin</option>
                    <option value="weight">weight</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="edit_staff_ic" class="block text-sm font-medium text-gray-700 mb-1">IC</label>
                <input type="text" id="edit_staff_ic" name="staff_ic" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_staff_password" class="block text-sm font-medium text-gray-700 mb-1">Edit Password</label>
                <input type="password" id="edit_staff_password" name="staff_password" class="w-full p-3 border border-gray-300 rounded-lg">
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeEditStaffModal()" class="bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">Cancel</button>
                <button type="submit" name="update_staff" class="btn-green text-white font-bold py-2 px-4 rounded">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editProductModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h3 class="text-xl font-semibold mb-4">Edit Product</h3>
        <form method="POST" id="editProductForm">
            <input type="hidden" id="edit_type_id" name="type_id">
            <div class="mb-4">
                <label for="edit_type_name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" id="edit_type_name" name="type_name" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="edit_price_per_kg" class="block text-sm font-medium text-gray-700 mb-1">Price/Kg</label>
                <input type="text" id="edit_price_per_kg" name="price_per_kg" class="w-full p-3 border border-gray-300 rounded-lg" required>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeEditProductModal()" class="bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">Cancel</button>
                <button type="submit" name="update_product" class="btn-green text-white font-bold py-2 px-4 rounded">Update</button>
            </div>
        </form>
    </div>
</div>


<script>
function toggleDropdownMenu()
{
    const menu = document.getElementById('dropdownMenu');
    menu.classList.toggle('hidden');
    menu.classList.toggle('block');
}

// Optional: Close menu if click outside
document.addEventListener('click', function(e) {
    const toggle = document.getElementById('dropdownToggle');
    const menu = document.getElementById('dropdownMenu');

    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
        menu.classList.remove('block');
    }
});
</script>

<script>
// ===== Helpers =====
function toggleMenu()
{
    const menu = document.getElementById('mobile-menu');
    if (!menu) { return; }
    menu.classList.toggle('hidden');
    menu.classList.toggle('block');
}

function toggleSection(id)
{
    var el = document.getElementById(id);
    if (!el) { return; }
    el.classList.toggle('active');
}

// ===== Modals =====
function openEditCustomerModal(id, name, ic, phone, address)
{
    document.getElementById('edit_customer_id').value = id;
    document.getElementById('edit_customer_name').value = name;
    document.getElementById('edit_customer_ic').value = ic;
    document.getElementById('edit_customer_phone').value = phone;
    document.getElementById('edit_customer_address').value = address;
    document.getElementById('editCustomerModal').classList.remove('hidden');
}
function closeEditCustomerModal()
{
    document.getElementById('editCustomerModal').classList.add('hidden');
}

function openEditStaffModal(id, name, ic, dept)
{
    document.getElementById('edit_staff_id').value = id;
    document.getElementById('edit_staff_name').value = name;
    document.getElementById('edit_staff_ic').value = ic;
    document.getElementById('edit_staff_dept').value = dept;

    // leave password blank
    var pass = document.getElementById('edit_staff_password');
    if (pass) { pass.value = pass; }

    document.getElementById('editStaffModal').classList.remove('hidden');
}
function closeEditStaffModal()
{
    document.getElementById('editStaffModal').classList.add('hidden');
}

function openEditProductModal(id, name, price)
{
    document.getElementById('edit_type_id').value = id;
    document.getElementById('edit_type_name').value = name;
    document.getElementById('edit_price_per_kg').value = price;
    document.getElementById('editProductModal').classList.remove('hidden');
}
function closeEditProductModal()
{
    document.getElementById('editProductModal').classList.add('hidden');
}

// Close modals when clicking backdrop
['editCustomerModal','editStaffModal','editProductModal'].forEach(function(mid)
{
    var modal = document.getElementById(mid);
    if (!modal) { return; }
    modal.addEventListener('click', function(e)
    {
        if (e.target === this)
        {
            this.classList.add('hidden');
        }
    });
});

// ===== Report date inputs (guard missing) =====
var sd = document.getElementById('start_date');
var ed = document.getElementById('end_date');
if (sd && ed)
{
    sd.valueAsDate = new Date();
    ed.valueAsDate = new Date();
}

// Scroll to customer section if searched
document.addEventListener("DOMContentLoaded", function() 
{
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search_customer')) 
    {
        // Get all sections
        const custSection = document.getElementById('custSection');
        const staffSection = document.getElementById('staffSection');
        const productSection = document.getElementById('productSection');

        // Close others
        if (staffSection) { staffSection.classList.remove('active'); }
        if (productSection) { productSection.classList.remove('active'); }

        // Open customer section only
        if (custSection)
        {
            custSection.classList.add('active');
            custSection.scrollIntoView({ behavior: 'smooth' });
        }
    }
});


// Scroll to staff section if searched
document.addEventListener("DOMContentLoaded", function() 
{
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search_staff')) 
    {
        // Section elements
        const staffSection = document.getElementById('staffSection');
        const custSection = document.getElementById('custSection');
        const productSection = document.getElementById('productSection');

        // Close others
        if (custSection) { custSection.classList.remove('active'); }
        if (productSection) { productSection.classList.remove('active'); }

        // Open staff section
        if (staffSection)
        {
            staffSection.classList.add('active');
            staffSection.scrollIntoView({ behavior: 'smooth' });
        }
    }
});


// Scroll to product section if searched
document.addEventListener("DOMContentLoaded", function() 
{
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search_product')) 
    {
        // Get all sections
        const productSection = document.getElementById('productSection');
        const custSection = document.getElementById('custSection');
        const staffSection = document.getElementById('staffSection');

        // Close other sections
        if (custSection) { custSection.classList.remove('active'); }
        if (staffSection) { staffSection.classList.remove('active'); }

        // Open product section only
        if (productSection)
        {
            productSection.classList.add('active');
            productSection.scrollIntoView({ behavior: 'smooth' });
        }
    }
});



</script>
</body>
</html>

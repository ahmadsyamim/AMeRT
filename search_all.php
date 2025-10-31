<?php
include('config.php');

// Get query
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$response = [
    'customers' => '',
    'staff'     => '',
    'products'  => ''
];

// Helper: render rows safely
function td($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// If empty query => return all (so the tables refill nicely)
if ($q === '')
{
    // Customers
    $res = $connect->query("SELECT * FROM customer ORDER BY customer_name");
    while ($r = $res->fetch_assoc())
    {
        $response['customers'] .= "<tr class='border-b'>
            <td class='py-2 px-4'>".td($r['customer_name'])."</td>
            <td class='py-2 px-4'>".td($r['customer_ic'])."</td>
            <td class='py-2 px-4'>".td($r['customer_phone'])."</td>
            <td class='py-2 px-4'>".td($r['customer_address'])."</td>
            <td class='py-2 px-4'>
                <div class='flex space-x-2'>
                    <button onclick=\"openEditCustomerModal('".td($r['customer_id'])."','".td($r['customer_name'])."','".td($r['customer_ic'])."','".td($r['customer_phone'])."','".td($r['customer_address'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                    <form method='POST' onsubmit=\"return confirm('Delete this customer?');\">
                        <input type='hidden' name='customer_id' value='".td($r['customer_id'])."'>
                        <button type='submit' name='delete_customer' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                    </form>
                </div>
            </td>
        </tr>";
    }

    // Staff
    $res = $connect->query("SELECT * FROM staff ORDER BY staff_name");
    while ($r = $res->fetch_assoc())
    {
        $response['staff'] .= "<tr class='border-b'>
            <td class='py-2 px-4'>".td($r['staff_name'])."</td>
            <td class='py-2 px-4'>".td($r['staff_ic'])."</td>
            <td class='py-2 px-4'>".td($r['staff_dept'])."</td>
            <td class='py-2 px-4'>
                <div class='flex space-x-2'>
                    <button onclick=\"openEditStaffModal('".td($r['staff_id'])."','".td($r['staff_name'])."','".td($r['staff_ic'])."','".td($r['staff_dept'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                    <form method='POST' onsubmit=\"return confirm('Delete this staff member?');\">
                        <input type='hidden' name='staff_id' value='".td($r['staff_id'])."'>
                        <button type='submit' name='delete_staff' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                    </form>
                </div>
            </td>
        </tr>";
    }

    // Products
    $res = $connect->query("SELECT * FROM item_types ORDER BY type_name");
    while ($r = $res->fetch_assoc())
    {
        $response['products'] .= "<tr class='border-b'>
            <td class='py-2 px-4 text-center'>".td($r['type_name'])."</td>
            <td class='py-2 px-4'>RM ".td($r['price_per_kg'])."</td>
            <td class='py-2 px-4'>
                <div class='flex space-x-2'>
                    <button onclick=\"openEditProductModal('".td($r['type_id'])."','".td($r['type_name'])."','".td($r['price_per_kg'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                    <form method='POST' onsubmit=\"return confirm('Delete this product?');\">
                        <input type='hidden' name='type_id' value='".td($r['type_id'])."'>
                        <button type='submit' name='delete_product' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                    </form>
                </div>
            </td>
        </tr>";
    }

    echo json_encode($response);
    exit();
}

// With keyword: use prepared LIKE across attributes
$like = "%$q%";

// Customers
$stmt = $connect->prepare("SELECT * FROM customer 
                           WHERE customer_name LIKE ? 
                              OR customer_ic LIKE ? 
                              OR customer_phone LIKE ?
                              OR customer_address LIKE ?
                           ORDER BY customer_name");
$stmt->bind_param("ssss", $like, $like, $like, $like);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc())
{
    $response['customers'] .= "<tr class='border-b'>
        <td class='py-2 px-4'>".td($r['customer_name'])."</td>
        <td class='py-2 px-4'>".td($r['customer_ic'])."</td>
        <td class='py-2 px-4'>".td($r['customer_phone'])."</td>
        <td class='py-2 px-4'>".td($r['customer_address'])."</td>
        <td class='py-2 px-4'>
            <div class='flex space-x-2'>
                <button onclick=\"openEditCustomerModal('".td($r['customer_id'])."','".td($r['customer_name'])."','".td($r['customer_ic'])."','".td($r['customer_phone'])."','".td($r['customer_address'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                <form method='POST' onsubmit=\"return confirm('Delete this customer?');\">
                    <input type='hidden' name='customer_id' value='".td($r['customer_id'])."'>
                    <button type='submit' name='delete_customer' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                </form>
            </div>
        </td>
    </tr>";
}
$stmt->close();

// Staff
$stmt = $connect->prepare("SELECT * FROM staff 
                           WHERE staff_name LIKE ? 
                              OR staff_ic LIKE ? 
                              OR staff_dept LIKE ?
                           ORDER BY staff_name");
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc())
{
    $response['staff'] .= "<tr class='border-b'>
        <td class='py-2 px-4'>".td($r['staff_name'])."</td>
        <td class='py-2 px-4'>".td($r['staff_ic'])."</td>
        <td class='py-2 px-4'>".td($r['staff_dept'])."</td>
        <td class='py-2 px-4'>
            <div class='flex space-x-2'>
                <button onclick=\"openEditStaffModal('".td($r['staff_id'])."','".td($r['staff_name'])."','".td($r['staff_ic'])."','".td($r['staff_dept'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                <form method='POST' onsubmit=\"return confirm('Delete this staff member?');\">
                    <input type='hidden' name='staff_id' value='".td($r['staff_id'])."'>
                    <button type='submit' name='delete_staff' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                </form>
            </div>
        </td>
    </tr>";
}
$stmt->close();

// Products
$stmt = $connect->prepare("SELECT * FROM item_types 
                           WHERE type_name LIKE ? 
                              OR type_category LIKE ? 
                              OR price_per_kg LIKE ?
                           ORDER BY type_name");
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc())
{
    $response['products'] .= "<tr class='border-b'>
        <td class='py-2 px-4 text-center'>".td($r['type_name'])."</td>
        <td class='py-2 px-4'>RM ".td($r['price_per_kg'])."</td>
        <td class='py-2 px-4'>
            <div class='flex space-x-2'>
                <button onclick=\"openEditProductModal('".td($r['type_id'])."','".td($r['type_name'])."','".td($r['price_per_kg'])."')\" class='btn-yellow text-white font-bold py-1 px-3 rounded'>Edit</button>
                <form method='POST' onsubmit=\"return confirm('Delete this product?');\">
                    <input type='hidden' name='type_id' value='".td($r['type_id'])."'>
                    <button type='submit' name='delete_product' class='btn-red text-white font-bold py-1 px-3 rounded'>Delete</button>
                </form>
            </div>
        </td>
    </tr>";
}
$stmt->close();

echo json_encode($response);

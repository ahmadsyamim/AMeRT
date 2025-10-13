<?php
include('config.php');
//session_start();

if (!isset($_POST['transaction_id'])) 
{
    die("Transaction ID not provided.");
}

$transaction_id = intval($_POST['transaction_id']);

// get transaction details
$sql = "SELECT rt.*, c.customer_name, c.customer_ic, c.customer_phone
        FROM recycling_transactions rt
        JOIN customer c ON rt.customer_id = c.customer_id
        WHERE rt.transaction_id = $transaction_id";
		
$result = $connect->query($sql);
$transaction = $result->fetch_assoc();

if (!$transaction) 
{
    die("Transaction not found.");
}

// Get items
$sql_items = "SELECT ti.*, it.type_name 
              FROM transaction_items ti
              JOIN item_types it ON ti.type_id = it.type_id 
              WHERE ti.transaction_id = $transaction_id";
			  
$result_items = $connect->query($sql_items);
$items = [];

while ($row = $result_items->fetch_assoc()) 
{
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt - Transaction #<?php echo $transaction_id; ?></title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 5px solid #ddd; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2><?php echo $title;?> Receipt</h2>
    <p><strong>Transaction ID:</strong> #<?php echo $transaction['transaction_id']; ?></p>
    <p><strong>Date:</strong> <?php echo $transaction['transaction_date']; ?></p>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($transaction['customer_name']); ?> (IC: <?php echo htmlspecialchars($transaction['customer_ic']); ?>)</p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($transaction['customer_phone']); ?></p>

    <h3>Items</h3>
    <table>
        <thead>
            <tr>
                <th>Type</th>
                <th>Weight (kg)</th>
                <th>Subtotal (RM)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['type_name']); ?></td>
                <td><?php echo $item['weight']; ?></td>
                <td><?php echo number_format($item['subtotal'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3><u>Total: RM <?php echo number_format($transaction['total_amount'], 2); ?></u></h3>

	  <p style="margin-top:40px;">
		Verified By: 
		<?php 
			if ($transaction['status'] === 'paid' && !empty($transaction['verified_by'])) {
				echo htmlspecialchars($transaction['verified_by']); 
			} 
			else 
			{
				echo "System";
			}
		?>
	</p>
    <p>Date: <?php echo date("d-m-Y H:i"); ?></p>
</body>
</html>

<script>
    window.onload = function() 
	{
        window.print();
    };
    window.onafterprint = function() 
	{
        window.close();
    };
</script>
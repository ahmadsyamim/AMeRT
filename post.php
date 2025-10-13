<?php
require_once('config.php');
requireAdminAuth(); // Add authentication

// Check if parameters are provided
if (isset($_GET['start_date']) && isset($_GET['end_date']) && isset($_GET['report_type'])) 
{
    $start_date = $connect->real_escape_string($_GET['start_date']);
    $end_date = $connect->real_escape_string($_GET['end_date']);
    $report_type = $connect->real_escape_string($_GET['report_type']);
    
    if ($report_type === 'sales') 
	{
        // Query to get sales data with date filtering
        $query = "SELECT rt.transaction_id, rt.transaction_date, c.customer_name, c.customer_ic,
                         it.type_name, ti.weight, it.price_per_kg, ti.subtotal
                  FROM recycling_transactions rt
                  JOIN customer c ON rt.customer_id = c.customer_id
                  JOIN transaction_items ti ON rt.transaction_id = ti.transaction_id
                  JOIN item_types it ON ti.type_id = it.type_id
                  WHERE rt.transaction_date BETWEEN '$start_date' AND '$end_date'
                  ORDER BY rt.transaction_date, rt.transaction_id";

        $result = $connect->query($query);
		require_once('export_service.php');

        $postResult = [];
        while ($row = $result->fetch_assoc()) 
		{
            $postResult[] = $row;
        }

        // Run export
        $export = new ExportService();
        $export->exportExcel($postResult, [], $report_type, $start_date, $end_date);
        exit();
    } 
	else 
	{
        echo "Only sales reports are supported for Excel export at this time.";
    }
} 
else 
{
    echo "Missing parameters. Please provide start_date, end_date, and report_type.";
}
?>
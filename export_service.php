<?php
class ExportService
{
    public function exportExcel($postResult, $columnResult, $reportType, $startDate, $endDate)
    {
        // Organize data by transaction
        $transactions = [];
        foreach ($postResult as $row) 
		{
            $transId = $row['transaction_id'];
            if (!isset($transactions[$transId])) 
			{
                $transactions[$transId] = 
				[
                    'transaction_date' => $row['transaction_date'],
                    'customer_name' => $row['customer_name'],
                    'customer_ic' => $row['customer_ic'],
                    'items' => []
                ];
            }
            
            $transactions[$transId]['items'][] = 
			[
                'type_name' => $row['type_name'],
                'weight' => $row['weight'],
                'price_per_kg' => $row['price_per_kg'],
                'subtotal' => $row['subtotal']
            ];
        }
        
        // Calculate totals
        $grandTotal = 0;
        foreach ($transactions as $id => $transaction) 
		{
            $transactionTotal = 0;
            foreach ($transaction['items'] as $item) 
			{
                $transactionTotal += $item['subtotal'];
            }
            $transactions[$id]['total'] = $transactionTotal;
            $grandTotal += $transactionTotal;
        }
        
        // Generate Excel content
        $output = '<html xmlns:o="urn:schemas-microsoft-com:office:office" 
                   xmlns:x="urn:schemas-microsoft-com:office:excel" 
                   xmlns="http://www.w3.org/TR/REC-html40">
                   <head>
                   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
                   <!--[if gte mso 9]>
                   <xml>
                   <x:ExcelWorkbook>
                   <x:ExcelWorksheets>
                   <x:ExcelWorksheet>
                   <x:Name>Laporan Jualan</x:Name>
                   <x:WorksheetOptions>
                   <x:DisplayGridlines/>
                   </x:WorksheetOptions>
                   </x:ExcelWorksheet>
                   </x:ExcelWorksheets>
                   </x:ExcelWorkbook>
                   </xml>
                   <![endif]-->
                   <style>
                   td { mso-number-format:\\@; }
                   .header { font-weight: bold; background-color: #E0E0E0; text-align: center; }
                   .total { font-weight: bold; }
                   </style>
                   </head>
                   <body>';
        
        $output .= '<table border="1" cellpadding="3" cellspacing="0">';
        $output .= '<tr><th colspan="8" style="text-align: center; font-size: 16px; font-weight: bold;">LAPORAN JUALAN</th></tr>';
        $output .= '<tr><th colspan="8" style="text-align: center;">Tempoh: '.$startDate.' - '.$endDate.'</th></tr>';
        $output .= '<tr><td colspan="8"></td></tr>';
        
        // Table header
        $output .= '<tr>
                    <th class="header">BIL</th>
                    <th class="header">NAMA</th>
                    <th class="header">NO. BIL</th>
                    <th class="header">SENARAI BARANGAN</th>
                    <th class="header">KUANTITI (KG)</th>
                    <th class="header">HARGA/KG</th>
                    <th class="header">(RM)</th>
                    <th class="header">JUMLAH (RM)</th>
                  </tr>';
        
        $bil = 1;
        foreach ($transactions as $id => $transaction) 
		{
            $firstItem = true;
            $itemCount = count($transaction['items']);
            
            foreach ($transaction['items'] as $index => $item)
			{
                $output .= '<tr>';
                
                if ($firstItem) 
				{
                    $output .= '<td rowspan="'.$itemCount.'">'.$bil.'</td>';
                    $output .= '<td rowspan="'.$itemCount.'">'.$transaction['customer_name'].'</td>';
                    $output .= '<td rowspan="'.$itemCount.'">'.$id.'</td>';
                    $firstItem = false;
                }
                
                $output .= '<td>'.$item['type_name'].'</td>';
                $output .= '<td>'.$item['weight'].'</td>';
                $output .= '<td>'.$item['price_per_kg'].'</td>';
                $output .= '<td>'.$item['subtotal'].'</td>';
                
                if ($index === 0) 
				{
                    $output .= '<td rowspan="'.$itemCount.'">'.$transaction['total'].'</td>';
                }
                
                $output .= '</tr>';
            }
            
            $bil++;
        }
        
        // Grand total row
        $output .= '<tr>
                    <td colspan="7" style="text-align: right; font-weight: bold;">JUMLAH KESELURUHAN (RM)</td>
                    <td style="font-weight: bold;">'.$grandTotal.'</td>
                  </tr>';
        
        $output .= '</table></body></html>';
        
        // Send headers
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="sales_report_'.$startDate.'_to_'.$endDate.'.xls"');
        header('Cache-Control: max-age=0');
        
        // Clear any previous output
        if (ob_get_length()) ob_clean();
        
        echo $output;
        exit;
    }
}
?>
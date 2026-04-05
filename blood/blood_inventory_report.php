<?php
session_start();
include "lib/autoload.php";
include "lib/admin_session_check.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Inventory Report - Blood Donor Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .report-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
        }
        .blood-group {
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
        }
        .status-good { color: #28a745; font-weight: bold; }
        .status-low { color: #ffc107; font-weight: bold; }
        .status-critical { color: #dc3545; font-weight: bold; }
        .summary-stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="report-container">
        <div class="header">
            <h1>Blood Inventory Report</h1>
            <p>Blood Donor Management System</p>
            <p>Generated on: <?php echo date('d-m-Y H:i:s'); ?></p>
        </div>
        
        <?php
            $_dbo=new dbOperation;
            $_cf=new commonFunction;
            $_ltd=new loadTableData;

            $results_v = $_ltd->list_blood_inventory_content();
            
            // Calculate statistics
            $total_units = 0;
            $good_stock = 0;
            $low_stock = 0;
            $critical_stock = 0;
            $stats_data = [];
            
            while($row = $results_v->fetch_assoc()) {
                $stats_data[] = $row;
                $total_units += $row['quantity'];
                
                if($row['quantity'] > 5) {
                    $good_stock++;
                } elseif($row['quantity'] > 2) {
                    $low_stock++;
                } else {
                    $critical_stock++;
                }
            }
        ?>
        
        <!-- Summary Statistics -->
        <div class="summary-stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $total_units; ?></div>
                <div>Total Units</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-good"><?php echo $good_stock; ?></div>
                <div>Good Stock</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-low"><?php echo $low_stock; ?></div>
                <div>Low Stock</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-critical"><?php echo $critical_stock; ?></div>
                <div>Critical Stock</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Stock Status</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                 <?php   
                    if(count($stats_data) > 0)
                    {
                        $sno=1;
                        foreach($stats_data as $row)
                        {
                            $status_class = $row['quantity'] > 5 ? 'status-good' : ($row['quantity'] > 2 ? 'status-low' : 'status-critical');
                            $status_text = $row['quantity'] > 5 ? 'Good Stock' : ($row['quantity'] > 2 ? 'Low Stock' : 'Critical');
                        ?>
                            <tr>
                                <td><?php echo $sno; ?></td>
                                <td><span class="blood-group"><?php echo $row['blood_group']; ?></span></td>
                                <td><?php echo $row['quantity']; ?> Units</td>
                                <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                <td><?php echo $_cf->date_time_format1($row['last_updated']); ?></td>
                            </tr>
                        <?php
                            $sno++;
                        }
                    }
                    ?>
            </tbody>
        </table>
        
        <div class="footer">
            <p><strong>Stock Status Legend:</strong></p>
            <p>Good Stock: > 5 units | Low Stock: 3-5 units | Critical: ≤ 2 units</p>
            <p>Generated by: Blood Donor Management System</p>
        </div>

        <button class="no-print" onclick="window.print()">Print Report</button>
    </div>

</body>
</html>
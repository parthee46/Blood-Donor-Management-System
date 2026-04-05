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
    <title>Blood Request Report - Blood Donor Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .report-container {
            max-width: 1000px;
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
            font-size: 12px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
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
            padding: 2px 6px;
            border-radius: 3px;
           
        }
        .status-approved { color: #28a745; font-weight: bold; }
        .status-pending { color: #ffc107; font-weight: bold; }
        .status-rejected { color: #dc3545; font-weight: bold; }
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
            font-size: 20px;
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
            <h1>Blood Request Report</h1>
            <p>Blood Donor Management System</p>
            <p>Generated on: <?php echo date('d-m-Y H:i:s'); ?></p>
        </div>
        
        <?php
            $_dbo=new dbOperation;
            $_cf=new commonFunction;
            $_ltd=new loadTableData;

            $results_v = $_ltd->list_blood_requests_content();
            
            // Calculate statistics
            $total_requests = 0;
            $approved_requests = 0;
            $pending_requests = 0;
            $rejected_requests = 0;
            $stats_data = [];
            
            while($row = $results_v->fetch_assoc()) {
                $stats_data[] = $row;
                $total_requests++;
                
                if($row['status'] == 'Approved') {
                    $approved_requests++;
                } elseif($row['status'] == 'Pending') {
                    $pending_requests++;
                } else {
                    $rejected_requests++;
                }
            }
        ?>
        
        <!-- Summary Statistics -->
        <div class="summary-stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $total_requests; ?></div>
                <div>Total Requests</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-approved"><?php echo $approved_requests; ?></div>
                <div>Approved</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-pending"><?php echo $pending_requests; ?></div>
                <div>Pending</div>
            </div>
            <div class="stat-item">
                <div class="stat-number status-rejected"><?php echo $rejected_requests; ?></div>
                <div>Rejected</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Request ID</th>
                    <th>Recipient</th>
                    <th>Contact</th>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                 <?php   
                    if(count($stats_data) > 0)
                    {
                        $sno=1;
                        foreach($stats_data as $row)
                        {
                            $status_class = $row['status'] == 'Approved' ? 'status-approved' : ($row['status'] == 'Pending' ? 'status-pending' : 'status-rejected');
                        ?>
                            <tr>
                                <td><?php echo $sno; ?></td>
                                <td>#BR<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo $row['recipient_name']; ?></td>
                                <td><?php echo $row['recipient_contact']; ?></td>
                                <td><span class="blood-group"><?php echo $row['blood_group']; ?></span></td>
                                <td><?php echo $row['quantity']; ?> Units</td>
                                <td><?php echo $_cf->date_format1($row['request_date']); ?></td>
                                <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                                <td><?php echo substr($row['remarks'], 0, 30) . (strlen($row['remarks']) > 30 ? '...' : ''); ?></td>
                            </tr>
                        <?php
                            $sno++;
                        }
                    }
                    ?>
            </tbody>
        </table>
        
        <div class="footer">
            <p><strong>Status Summary:</strong> Approved: <?php echo $approved_requests; ?> | Pending: <?php echo $pending_requests; ?> | Rejected: <?php echo $rejected_requests; ?></p>
            <p>Generated by: Blood Donor Management System</p>
        </div>

        <button class="no-print" onclick="window.print()">Print Report</button>
    </div>

</body>
</html>
<?php
session_start();
include "lib/autoload.php";

// Check if donor is logged in
if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] != 'donor') {
    header("Location: donor_login.php");
    exit;
}

$_dbo = new dbOperation;
$_cf = new commonFunction;

// Get donor information
$donor_id = $_SESSION['donor_id'];
$sql_donor = "SELECT * FROM donors WHERE id=$donor_id LIMIT 1";
$donor_result = mysqli_query($_dbo->_conn, $sql_donor);
$donor = $donor_result->fetch_assoc();

// Check if donor can donate
$can_donate = $_cf->can_donate($donor['last_donation']);
$days_since = $_cf->days_since_last_donation($donor['last_donation']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donation History - Blood Donor Management System</title>
  <?php include "inc/form_top_links.php"; ?>
  <style>
    body {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      min-height: 100vh;
    }
    .main-container {
      padding: 20px;
    }
    .donation-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .donation-header {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .can-donate { background: #d4edda; border: 1px solid #c3e6cb; }
    .cannot-donate { background: #f8d7da; border: 1px solid #f5c6cb; }
  </style>
</head>
<body>

<div class="main-container">
  <div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="donation-card">
          <div class="donation-header">
            <h2><i class="fas fa-heart"></i> My Donation History</h2>
            <p class="mb-0">Track your blood donation journey</p>
            <div class="mt-3">
              <a href="donor_dashboard.php" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
              </a>
              <a href="donor_donation_record.php" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Record New Donation
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Eligibility Status -->
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card donation-card">
          <div class="card-header <?php echo $can_donate ? 'bg-success' : 'bg-danger'; ?> text-white">
            <h4>
              <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i> 
              Current Status
            </h4>
          </div>
          <div class="card-body">
            <div class="alert <?php echo $can_donate ? 'can-donate' : 'cannot-donate'; ?>">
              <?php if ($can_donate): ?>
                <h5><i class="fas fa-thumbs-up text-success"></i> You are eligible to donate!</h5>
                <p class="mb-0">
                  <?php if ($donor['last_donation']): ?>
                    It has been <?php echo $days_since; ?> days since your last donation.
                  <?php else: ?>
                    This will be your first recorded donation.
                  <?php endif; ?>
                </p>
              <?php else: ?>
                <h5><i class="fas fa-thumbs-down text-danger"></i> You are not yet eligible</h5>
                <p class="mb-0">
                  You can donate again in <?php echo (56 - $days_since); ?> days.
                  <br><small>Minimum 56 days gap required between donations.</small>
                </p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="card donation-card">
          <div class="card-header bg-info text-white">
            <h4><i class="fas fa-chart-line"></i> Donation Stats</h4>
          </div>
          <div class="card-body">
            <?php
            // Check if donations table exists, if not use basic stats
            $table_check = mysqli_query($_dbo->_conn, "SHOW TABLES LIKE 'donations'");
            if ($table_check && $table_check->num_rows > 0) {
                $stats_sql = "SELECT COUNT(*) as total_donations, MIN(donation_date) as first_donation 
                             FROM donations WHERE donor_id = $donor_id";
                $stats_result = mysqli_query($_dbo->_conn, $stats_sql);
                $stats = $stats_result->fetch_assoc();
                
                $total_donations = $stats['total_donations'];
                $first_donation = $stats['first_donation'];
            } else {
                // Fallback to simple count based on last_donation
                $total_donations = $donor['last_donation'] ? '1+' : '0';
                $first_donation = $donor['last_donation'];
            }
            ?>
            <table class="table table-borderless">
              <tr>
                <td><strong>Total Donations:</strong></td>
                <td><span class="badge badge-primary"><?php echo $total_donations; ?></span></td>
              </tr>
              <tr>
                <td><strong>First Donation:</strong></td>
                <td><?php echo $first_donation ? date('d-m-Y', strtotime($first_donation)) : 'Not recorded'; ?></td>
              </tr>
              <tr>
                <td><strong>Lives Saved:</strong></td>
                <td><span class="badge badge-success"><?php echo is_numeric($total_donations) ? ($total_donations * 3) : '3+'; ?></span></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation History -->
    <div class="row">
      <div class="col-12">
        <div class="card donation-card">
          <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-history"></i> Donation Records</h4>
          </div>
          <div class="card-body">
            <?php
            // Check if donations table exists
            if ($table_check && $table_check->num_rows > 0) {
                $history_sql = "SELECT * FROM donations WHERE donor_id = $donor_id ORDER BY donation_date DESC";
                $history_result = mysqli_query($_dbo->_conn, $history_sql);
                
                if ($history_result && $history_result->num_rows > 0) {
                    echo '<div class="table-responsive">
                            <table class="table table-hover">
                              <thead class="bg-light">
                                <tr>
                                  <th>#</th>
                                  <th>Date</th>
                                  <th>Location</th>
                                  <th>Quantity</th>
                                  <th>Status</th>
                                  <th>Remarks</th>
                                </tr>
                              </thead>
                              <tbody>';
                    
                    $count = 1;
                    while ($donation = $history_result->fetch_assoc()) {
                        $status_class = $donation['status'] == 'Verified' ? 'success' : 'info';
                        echo '<tr>
                                <td>'.$count.'</td>
                                <td>'.date('d-m-Y', strtotime($donation['donation_date'])).'</td>
                                <td>'.($donation['donation_location'] ?: 'Not specified').'</td>
                                <td>'.$donation['quantity_donated'].' ml</td>
                                <td><span class="badge badge-'.$status_class.'">'.$donation['status'].'</span></td>
                                <td>'.substr($donation['remarks'] ?: '', 0, 50).'</td>
                              </tr>';
                        $count++;
                    }
                    
                    echo '    </tbody>
                            </table>
                          </div>';
                } else {
                    echo '<div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> No detailed donation records found.
                          </div>';
                }
            } else {
                // Show basic information from donors table
                echo '<div class="alert alert-warning">
                        <h6><i class="fas fa-database"></i> Basic Donation Information:</h6>';
                
                if ($donor['last_donation']) {
                    echo '<p><strong>Last Donation:</strong> '.date('d-m-Y', strtotime($donor['last_donation'])).'</p>';
                    echo '<p><strong>Days Since Last Donation:</strong> '.$days_since.' days</p>';
                } else {
                    echo '<p>No previous donations recorded.</p>';
                }
                
                echo '<p class="mb-0"><em>Detailed donation tracking is available. Contact admin to enable full history tracking.</em></p>
                      </div>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation Impact -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card donation-card">
          <div class="card-header bg-success text-white">
            <h5><i class="fas fa-heart"></i> Your Donation Impact</h5>
          </div>
          <div class="card-body">
            <div class="row text-center">
              <div class="col-md-3">
                <div class="card bg-primary text-white">
                  <div class="card-body">
                    <h3><?php echo is_numeric($total_donations) ? $total_donations : '1+'; ?></h3>
                    <p>Donations Made</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card bg-success text-white">
                  <div class="card-body">
                    <h3><?php echo is_numeric($total_donations) ? ($total_donations * 3) : '3+'; ?></h3>
                    <p>Lives Saved</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card bg-warning text-white">
                  <div class="card-body">
                    <h3><?php echo is_numeric($total_donations) ? ($total_donations * 450) : '450+'; ?></h3>
                    <p>ML Donated</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card bg-info text-white">
                  <div class="card-body">
                    <h3><?php echo $can_donate ? 'Ready' : (56 - $days_since).' days'; ?></h3>
                    <p><?php echo $can_donate ? 'To Donate' : 'Until Next'; ?></p>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="alert alert-success mt-3">
              <h6><i class="fas fa-award"></i> Thank You for Being a Life Saver!</h6>
              <p class="mb-0">Every donation counts. Your generosity helps save lives in emergency situations, surgeries, and medical treatments.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>

</body>
</html>
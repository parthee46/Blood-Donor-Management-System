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

// Check if donor can donate (basic calculation)
$can_donate = true;
$days_since = null;
if ($donor['last_donation']) {
    $last_donation_date = new DateTime($donor['last_donation']);
    $current_date = new DateTime();
    $days_since = $current_date->diff($last_donation_date)->days;
    $can_donate = $days_since >= 56;
}

// Calculate basic stats
$total_donations = $donor['last_donation'] ? 1 : 0; // Basic count since we only track last donation
$lives_saved = $total_donations * 3;
$blood_donated = $total_donations * 450; // ml
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donation History - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .history-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 50px auto;
    }
    .card-header {
      background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .navbar {
      background: rgba(255,255,255,0.95) !important;
      backdrop-filter: blur(10px);
    }
    .nav-brand {
      font-weight: bold;
      color: #11998e !important;
    }
    .can-donate { background: #d4edda; border: 1px solid #c3e6cb; }
    .cannot-donate { background: #f8d7da; border: 1px solid #f5c6cb; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container">
    <a class="navbar-brand nav-brand" href="donor_dashboard_new.php">
      <i class="fas fa-heartbeat"></i> Blood Bank System
    </a>
    <div class="navbar-nav ms-auto">
      <span class="nav-link">Welcome, <?php echo $donor['name']; ?></span>
      <a class="nav-link" href="donor_logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container" style="margin-top: 100px;">
  <div class="history-card">
    <div class="card-header">
      <h2><i class="fas fa-history"></i> My Donation History</h2>
      <p class="mb-0">Track your blood donation journey</p>
      <div class="mt-3">
        <a href="donor_dashboard_new.php" class="btn btn-light btn-sm">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="donation_entry_form.php" class="btn btn-success btn-sm">
          <i class="fas fa-plus"></i> Record New Donation
        </a>
      </div>
    </div>
    
    <div class="card-body p-4">
      <!-- Current Status -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header <?php echo $can_donate ? 'bg-success' : 'bg-warning'; ?> text-white">
              <h5>
                <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-clock'; ?>"></i> 
                Current Status
              </h5>
            </div>
            <div class="card-body">
              <div class="alert <?php echo $can_donate ? 'can-donate' : 'cannot-donate'; ?>">
                <?php if ($can_donate): ?>
                  <h6><i class="fas fa-thumbs-up text-success"></i> You are eligible to donate!</h6>
                  <p class="mb-0">
                    <?php if ($donor['last_donation']): ?>
                      It has been <?php echo $days_since; ?> days since your last donation.
                    <?php else: ?>
                      This will be your first recorded donation.
                    <?php endif; ?>
                  </p>
                <?php else: ?>
                  <h6><i class="fas fa-thumbs-down text-danger"></i> You are not yet eligible</h6>
                  <p class="mb-0">
                    You can donate again in <?php echo (56 - $days_since); ?> days.
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="card">
            <div class="card-header bg-info text-white">
              <h5><i class="fas fa-chart-line"></i> Donation Stats</h5>
            </div>
            <div class="card-body">
              <table class="table table-borderless">
                <tr>
                  <td><strong>Total Donations:</strong></td>
                  <td><span class="badge bg-primary"><?php echo $total_donations; ?>+</span></td>
                </tr>
                <tr>
                  <td><strong>First Donation:</strong></td>
                  <td><?php echo $donor['last_donation'] ? $_cf->date_format1($donor['last_donation']) : 'Not recorded'; ?></td>
                </tr>
                <tr>
                  <td><strong>Lives Saved:</strong></td>
                  <td><span class="badge bg-success"><?php echo $lives_saved; ?>+</span></td>
                </tr>
                <tr>
                  <td><strong>Blood Donated:</strong></td>
                  <td><span class="badge bg-warning"><?php echo $blood_donated; ?>+ ml</span></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Donation Records -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary text-white">
              <h5><i class="fas fa-list"></i> Donation Records</h5>
            </div>
            <div class="card-body">
              <?php if ($donor['last_donation']): ?>
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead class="bg-light">
                      <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Days Ago</th>
                        <th>Status</th>
                        <th>Notes</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>1</td>
                        <td><?php echo $_cf->date_format1($donor['last_donation']); ?></td>
                        <td><?php echo $days_since; ?> days ago</td>
                        <td><span class="badge bg-success">Completed</span></td>
                        <td>Last recorded donation</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                
                <div class="alert alert-info">
                  <i class="fas fa-info-circle"></i> <strong>Note:</strong> 
                  This system currently tracks your most recent donation. For complete history tracking, 
                  contact the administrator to enable detailed donation records.
                </div>
              <?php else: ?>
                <div class="alert alert-warning text-center">
                  <h5><i class="fas fa-exclamation-triangle"></i> No Donation Records Found</h5>
                  <p>You haven't recorded any donations yet.</p>
                  <a href="donation_entry_form.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Record Your First Donation
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Donation Impact -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-success text-white">
              <h5><i class="fas fa-heart"></i> Your Donation Impact</h5>
            </div>
            <div class="card-body">
              <div class="row text-center">
                <div class="col-md-3">
                  <div class="card bg-primary text-white">
                    <div class="card-body">
                      <h3><?php echo $total_donations; ?>+</h3>
                      <p>Donations Made</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="card bg-success text-white">
                    <div class="card-body">
                      <h3><?php echo $lives_saved; ?>+</h3>
                      <p>Lives Saved</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="card bg-warning text-white">
                    <div class="card-body">
                      <h3><?php echo $blood_donated; ?>+</h3>
                      <p>ML Donated</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="card bg-info text-white">
                    <div class="card-body">
                      <h3><?php echo $can_donate ? 'Ready' : (56 - $days_since); ?></h3>
                      <p><?php echo $can_donate ? 'To Donate' : 'Days Left'; ?></p>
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

      <!-- Donation Tips -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-warning text-white">
              <h5><i class="fas fa-lightbulb"></i> Donation Tips & Guidelines</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <h6>Preparation Tips:</h6>
                  <ul>
                    <li>Eat iron-rich foods regularly</li>
                    <li>Stay hydrated throughout the day</li>
                    <li>Get adequate sleep before donation</li>
                    <li>Avoid fatty foods before donation</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <h6>Health Benefits of Donating:</h6>
                  <ul>
                    <li>Regular health check-ups</li>
                    <li>Reduced risk of heart disease</li>
                    <li>Improved cardiovascular health</li>
                    <li>Sense of social responsibility</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-light py-4 mt-5">
  <div class="container text-center">
    <p class="text-muted mb-0">
      <i class="fas fa-shield-alt"></i> Secure Blood Bank Portal | Version 1.0 &copy; 2025
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
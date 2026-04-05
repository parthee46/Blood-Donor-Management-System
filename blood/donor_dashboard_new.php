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
$_lfd = new loadFormData;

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donor Dashboard - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .dashboard-header {
      background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
      color: white;
      padding: 40px 0;
      margin-bottom: 30px;
    }
    .dashboard-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      overflow: hidden;
    }
    .feature-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      padding: 30px;
      text-align: center;
      transition: transform 0.3s ease;
      margin-bottom: 20px;
    }
    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    .feature-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      color: white;
    }
    .btn-primary-custom {
      background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
    }
    .btn-success-custom {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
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
    <a class="navbar-brand nav-brand" href="#">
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

<div class="dashboard-header">
  <div class="container text-center">
    <h1><i class="fas fa-heart"></i> Donor Dashboard</h1>
    <p class="lead mb-0">Your journey to save lives</p>
  </div>
</div>

<div class="container">
  <!-- Quick Stats -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
          <i class="fas fa-tint"></i>
        </div>
        <h5>Blood Group</h5>
        <h3 class="text-danger"><?php echo $donor['blood_group']; ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
          <i class="fas fa-calendar-check"></i>
        </div>
        <h5>Last Donation</h5>
        <p class="mb-0">
          <?php
          if ($donor['last_donation']) {
              echo $_cf->date_format1($donor['last_donation']);
              echo "<br><small class='text-muted'>($days_since days ago)</small>";
          } else {
              echo "Never donated";
          }
          ?>
        </p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
        </div>
        <h5>Donation Status</h5>
        <p class="mb-0 <?php echo $can_donate ? 'text-success' : 'text-warning'; ?>">
          <?php echo $can_donate ? 'Eligible to Donate' : 'Need to Wait'; ?>
        </p>
      </div>
    </div>
  </div>

  <!-- Eligibility Status -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="dashboard-card">
        <div class="card-header <?php echo $can_donate ? 'bg-success' : 'bg-warning'; ?> text-white">
          <h4>
            <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-clock'; ?>"></i> 
            Donation Eligibility Status
          </h4>
        </div>
        <div class="card-body">
          <div class="alert <?php echo $can_donate ? 'can-donate' : 'cannot-donate'; ?>">
            <?php if ($can_donate): ?>
              <h5><i class="fas fa-thumbs-up text-success"></i> You are eligible to donate!</h5>
              <p class="mb-0">
                <?php if ($donor['last_donation']): ?>
                  It has been <?php echo $days_since; ?> days since your last donation. You can donate now!
                <?php else: ?>
                  This will be your first recorded donation. Great start to saving lives!
                <?php endif; ?>
              </p>
              <div class="mt-3">
                <a href="tel:+91-1234-567890" class="btn btn-success">
                  <i class="fas fa-phone"></i> Call Blood Bank
                </a>
                <a href="donation_entry_form.php" class="btn btn-primary ms-2">
                  <i class="fas fa-plus"></i> Record Donation
                </a>
              </div>
            <?php else: ?>
              <h5><i class="fas fa-thumbs-down text-danger"></i> You are not yet eligible to donate</h5>
              <p class="mb-0">
                You donated <?php echo $days_since; ?> days ago. You can donate again in <?php echo (56 - $days_since); ?> days.
                <br><small>Minimum 56 days gap required between donations for your safety.</small>
              </p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Features -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
          <i class="fas fa-plus-circle"></i>
        </div>
        <h5>Record Donation</h5>
        <p class="text-muted mb-3">Update your donation history after donating</p>
        <a href="donation_entry_form.php" class="btn btn-primary-custom text-white">
          <i class="fas fa-plus"></i> Add Donation
        </a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
          <i class="fas fa-history"></i>
        </div>
        <h5>Donation History</h5>
        <p class="text-muted mb-3">View your complete donation journey</p>
        <a href="donation_history.php" class="btn btn-success-custom text-white">
          <i class="fas fa-history"></i> View History
        </a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <i class="fas fa-heart"></i>
        </div>
        <h5>Impact Calculator</h5>
        <p class="text-muted mb-3">See how many lives you've saved</p>
        <button class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#impactModal">
          <i class="fas fa-calculator"></i> Calculate Impact
        </button>
      </div>
    </div>
  </div>

  <!-- Personal Information -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="dashboard-card">
        <div class="card-header bg-primary text-white">
          <h5><i class="fas fa-id-card"></i> My Information</h5>
        </div>
        <div class="card-body">
          <table class="table table-borderless">
            <tr>
              <td><strong>Name:</strong></td>
              <td><?php echo $donor['name']; ?></td>
            </tr>
            <tr>
              <td><strong>Gender:</strong></td>
              <td><?php echo $donor['gender']; ?></td>
            </tr>
            <tr>
              <td><strong>Age:</strong></td>
              <td><?php echo $donor['age']; ?> years</td>
            </tr>
            <tr>
              <td><strong>Blood Group:</strong></td>
              <td><span class="badge bg-danger"><?php echo $donor['blood_group']; ?></span></td>
            </tr>
            <tr>
              <td><strong>Contact:</strong></td>
              <td><?php echo $donor['contact']; ?></td>
            </tr>
            <tr>
              <td><strong>Status:</strong></td>
              <td><span class="badge bg-success"><?php echo $donor['status']; ?></span></td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="dashboard-card">
        <div class="card-header bg-info text-white">
          <h5><i class="fas fa-users"></i> Compatible Recipients</h5>
        </div>
        <div class="card-body">
          <p><strong>Your blood group (<?php echo $donor['blood_group']; ?>) can donate to:</strong></p>
          <p class="mb-3">
            <?php
            $compatible_recipients = array();
            
            // Simple compatibility check
            switch($donor['blood_group']) {
                case 'A+': $compatible_recipients = ['A+', 'AB+']; break;
                case 'A-': $compatible_recipients = ['A+', 'A-', 'AB+', 'AB-']; break;
                case 'B+': $compatible_recipients = ['B+', 'AB+']; break;
                case 'B-': $compatible_recipients = ['B+', 'B-', 'AB+', 'AB-']; break;
                case 'AB+': $compatible_recipients = ['AB+']; break;
                case 'AB-': $compatible_recipients = ['AB+', 'AB-']; break;
                case 'O+': $compatible_recipients = ['A+', 'B+', 'AB+', 'O+']; break;
                case 'O-': $compatible_recipients = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']; break;
            }
            
            echo '<span class="badge bg-success me-1">'.implode('</span> <span class="badge bg-success me-1">', $compatible_recipients).'</span>';
            ?>
          </p>
          
          <?php if ($donor['blood_group'] == 'O-'): ?>
            <div class="alert alert-warning">
              <i class="fas fa-star"></i> <strong>Universal Donor!</strong><br>
              Your blood can save anyone's life.
            </div>
          <?php endif; ?>
          
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Every donation can save up to <strong>3 lives</strong>!
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Impact Modal -->
<div class="modal fade" id="impactModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Your Donation Impact</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php
        // Calculate basic stats
        $total_donations = $donor['last_donation'] ? 1 : 0; // Basic count
        $lives_saved = $total_donations * 3;
        $blood_donated = $total_donations * 450; // ml
        ?>
        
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
          <p class="mb-0">Your generosity helps save lives in emergency situations, surgeries, and medical treatments. Every donation makes a real difference!</p>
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
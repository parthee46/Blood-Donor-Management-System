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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Record Donation - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .donation-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 50px auto;
      max-width: 800px;
    }
    .card-header {
      background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .form-floating label {
      color: #666;
    }
    .btn-submit {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
    }
    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(17, 153, 142, 0.3);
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
  <div class="donation-card">
    <div class="card-header">
      <h2><i class="fas fa-heart"></i> Record Blood Donation</h2>
      <p class="mb-0">Update your donation history after donating blood</p>
      <div class="mt-3">
        <a href="donor_dashboard_new.php" class="btn btn-light btn-sm">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>
    </div>
    
    <div class="card-body p-4">
      <!-- Eligibility Check -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header <?php echo $can_donate ? 'bg-success' : 'bg-warning'; ?> text-white">
              <h5>
                <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-clock'; ?>"></i> 
                Donation Eligibility Status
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
                  <h6><i class="fas fa-thumbs-down text-danger"></i> You are not yet eligible to donate</h6>
                  <p class="mb-0">
                    You donated <?php echo $days_since; ?> days ago. You can donate again in <?php echo (56 - $days_since); ?> days.
                    <br><small>Minimum 56 days gap required between donations.</small>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php
      if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) {
          unset($_SESSION['form_token']);
          
          $donation_date = $_dbo->clean_input($_POST["donation_date"]);
          $donation_location = $_dbo->clean_input($_POST["donation_location"]);
          $quantity_donated = $_dbo->clean_input($_POST["quantity_donated"]);
          $remarks = $_dbo->clean_input($_POST["remarks"]);
          
          if (!empty($donation_date)) {
              // Check if donation date is not in future
              if (strtotime($donation_date) <= strtotime(date('Y-m-d'))) {
                  // Update donor's last donation date
                  $sql = "UPDATE donors SET last_donation = '$donation_date' WHERE id = $donor_id";
                  
                  if (mysqli_query($_dbo->_conn, $sql)) {
                      $_cf->alert_display("success", "Donation recorded successfully! Thank you for saving lives.");
                      
                      // Refresh donor data
                      $donor_result = mysqli_query($_dbo->_conn, $sql_donor);
                      $donor = $donor_result->fetch_assoc();
                      
                      // Recalculate eligibility
                      if ($donor['last_donation']) {
                          $last_donation_date = new DateTime($donor['last_donation']);
                          $current_date = new DateTime();
                          $days_since = $current_date->diff($last_donation_date)->days;
                          $can_donate = $days_since >= 56;
                      }
                  } else {
                      $emsg = "Error: " . mysqli_error($_dbo->_conn);
                      $_cf->alert_display("danger", $emsg);
                  }
              } else {
                  $_cf->alert_display("warning", "Donation date cannot be in the future!");
              }
          } else {
              $_cf->alert_display("warning", "Please select donation date!");
          }
      }
      ?>

      <!-- Current Donor Info -->
      <div class="alert alert-info">
        <h6><i class="fas fa-user"></i> Donor Information:</h6>
        <div class="row">
          <div class="col-md-3">
            <strong>Name:</strong> <?php echo $donor['name']; ?>
          </div>
          <div class="col-md-3">
            <strong>Blood Group:</strong> <span class="badge bg-danger"><?php echo $donor['blood_group']; ?></span>
          </div>
          <div class="col-md-6">
            <strong>Last Donation:</strong> 
            <?php echo $donor['last_donation'] ? $_cf->date_format1($donor['last_donation']) : 'No previous donation recorded'; ?>
          </div>
        </div>
      </div>

      <?php if (!$can_donate): ?>
      <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> <strong>Note:</strong> 
        You are recording a donation but haven't met the 56-day gap requirement. 
        Please ensure this is a valid donation authorized by medical professionals.
      </div>
      <?php endif; ?>

      <form action="" method="post" class="needs-validation" novalidate>
        <?php
        $token = md5(uniqid(rand(), true));
        $_SESSION['form_token'] = $token;
        ?>
        <input type="hidden" name="form_token" value="<?php echo $token; ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <div class="form-floating mb-3">
              <input type="date" class="form-control" id="donation_date" name="donation_date" 
                     max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
              <label for="donation_date"><i class="fas fa-calendar-alt"></i> Donation Date</label>
            </div>
            <small class="text-muted">Date when you donated blood</small>
          </div>

          <div class="col-md-6">
            <div class="form-floating mb-3">
              <select class="form-select" id="quantity_donated" name="quantity_donated" required>
                <option value="450">450 ml (Standard)</option>
                <option value="350">350 ml (Reduced)</option>
                <option value="500">500 ml (Maximum)</option>
              </select>
              <label for="quantity_donated"><i class="fas fa-tint"></i> Quantity Donated</label>
            </div>
            <small class="text-muted">Standard donation is 450ml</small>
          </div>

          <div class="col-12">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="donation_location" name="donation_location" 
                     placeholder="Hospital/Blood Bank/Camp name">
              <label for="donation_location"><i class="fas fa-map-marker-alt"></i> Donation Location</label>
            </div>
            <small class="text-muted">Where did you donate blood? (Optional)</small>
          </div>

          <div class="col-12">
            <div class="form-floating mb-3">
              <textarea class="form-control" id="remarks" name="remarks" style="height: 100px" 
                        placeholder="Any additional notes about the donation..."></textarea>
              <label for="remarks"><i class="fas fa-notes-medical"></i> Additional Notes</label>
            </div>
            <small class="text-muted">Optional notes (e.g., voluntary camp, emergency donation, etc.)</small>
          </div>

          <div class="col-12">
            <div class="alert alert-success">
              <h6><i class="fas fa-heart"></i> Thank You for Donating!</h6>
              <div class="row">
                <div class="col-md-6">
                  <ul class="mb-0">
                    <li>Your donation can save up to 3 lives</li>
                    <li>Your body will replenish blood within 24-48 hours</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <ul class="mb-0">
                    <li>Regular donation helps maintain your health</li>
                    <li>You're making a real difference in someone's life</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 text-center">
            <button type="submit" name="form_data_submit" class="btn btn-submit btn-lg text-white">
              <i class="fas fa-heart"></i> Record Donation
            </button>
            <a href="donor_dashboard_new.php" class="btn btn-secondary btn-lg ms-2">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Donation Guidelines -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header bg-info text-white">
          <h5><i class="fas fa-info-circle"></i> Donation Guidelines</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <h6>Before Donation:</h6>
              <ul>
                <li>Get adequate sleep (6-8 hours)</li>
                <li>Eat a healthy meal 2-3 hours before</li>
                <li>Drink plenty of water</li>
                <li>Avoid alcohol 24 hours before</li>
                <li>Bring valid ID proof</li>
              </ul>
            </div>
            <div class="col-md-6">
              <h6>After Donation:</h6>
              <ul>
                <li>Rest for 10-15 minutes</li>
                <li>Drink extra fluids for next 24 hours</li>
                <li>Avoid heavy lifting for 4-6 hours</li>
                <li>Eat iron-rich foods</li>
                <li>Watch for any unusual symptoms</li>
              </ul>
            </div>
          </div>
          
          <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i> <strong>Important:</strong> 
            Only record actual donations. False records can affect blood bank inventory management and patient safety.
            Always donate through authorized medical facilities.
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
<script>
(function() {
  'use strict';
  window.addEventListener('load', function() {
    var forms = document.getElementsByClassName('needs-validation');
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>

</body>
</html>
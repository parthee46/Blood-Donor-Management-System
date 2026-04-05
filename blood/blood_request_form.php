<?php
session_start();
include "lib/autoload.php";

// Check if recipient is logged in
if (!isset($_SESSION['recipient_id']) || $_SESSION['user_type'] != 'recipient') {
    header("Location: recipient_login.php");
    exit;
}

$_dbo = new dbOperation;
$_cf = new commonFunction;

// Get recipient information
$recipient_id = $_SESSION['recipient_id'];
$sql_recipient = "SELECT * FROM recipients WHERE id=$recipient_id LIMIT 1";
$recipient_result = mysqli_query($_dbo->_conn, $sql_recipient);
$recipient = $recipient_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blood Request Form - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .request-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 50px auto;
      max-width: 800px;
    }
    .card-header {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .form-floating label {
      color: #666;
    }
    .btn-submit {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
    }
    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(238, 90, 36, 0.3);
    }
    .navbar {
      background: rgba(255,255,255,0.95) !important;
      backdrop-filter: blur(10px);
    }
    .nav-brand {
      font-weight: bold;
      color: #ff6b6b !important;
    }
    .blood-group-badge {
      padding: 8px 15px;
      border-radius: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container">
    <a class="navbar-brand nav-brand" href="recipient_dashboard_new.php">
      <i class="fas fa-heartbeat"></i> Blood Bank System
    </a>
    <div class="navbar-nav ms-auto">
      <span class="nav-link">Welcome, <?php echo $recipient['name']; ?></span>
      <a class="nav-link" href="recipient_logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container" style="margin-top: 100px;">
  <div class="request-card">
    <div class="card-header">
      <h2><i class="fas fa-tint"></i> Blood Request Form</h2>
      <p class="mb-0">Submit your blood requirement request</p>
      <div class="mt-3">
        <a href="recipient_dashboard_new.php" class="btn btn-light btn-sm">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>
    </div>
    
    <div class="card-body p-4">
      <?php
      if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) {
          unset($_SESSION['form_token']);
          
          $blood_group = $_dbo->clean_input($_POST["blood_group"]);
          $quantity = $_dbo->clean_input($_POST["quantity"]);
          $remarks = $_dbo->clean_input($_POST["remarks"]);
          
          $sql = "INSERT INTO `blood_requests` (recipient_id, blood_group, quantity, remarks, status) VALUES ($recipient_id, '$blood_group', $quantity, '$remarks', 'Pending')";
          
          if (mysqli_query($_dbo->_conn, $sql)) {
              $_cf->alert_display("success", "Blood request submitted successfully! We will review your request and notify you soon.");
          } else {
              $emsg = "Error: " . mysqli_error($_dbo->_conn);
              $_cf->alert_display("danger", $emsg);
          }
      }
      ?>

      <!-- Current User Info -->
      <div class="alert alert-info">
        <h6><i class="fas fa-user"></i> Requesting for:</h6>
        <div class="row">
          <div class="col-md-4">
            <strong>Name:</strong> <?php echo $recipient['name']; ?>
          </div>
          <div class="col-md-4">
            <strong>Your Blood Group:</strong> <span class="blood-group-badge bg-danger text-white"><?php echo $recipient['blood_group']; ?></span>
          </div>
          <div class="col-md-4">
            <strong>Contact:</strong> <?php echo $recipient['contact']; ?>
          </div>
        </div>
      </div>

      <form action="" method="post" class="needs-validation" novalidate>
        <?php
        $token = md5(uniqid(rand(), true));
        $_SESSION['form_token'] = $token;
        ?>
        <input type="hidden" name="form_token" value="<?php echo $token; ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <div class="form-floating mb-3">
              <select class="form-select" id="blood_group" name="blood_group" required>
                <option value="">Select Blood Group</option>
                <option value="A+" <?php echo ($recipient['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                <option value="A-" <?php echo ($recipient['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                <option value="B+" <?php echo ($recipient['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                <option value="B-" <?php echo ($recipient['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                <option value="AB+" <?php echo ($recipient['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                <option value="AB-" <?php echo ($recipient['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                <option value="O+" <?php echo ($recipient['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                <option value="O-" <?php echo ($recipient['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
              </select>
              <label for="blood_group"><i class="fas fa-tint"></i> Blood Group Required</label>
            </div>
            <small class="text-muted">Your blood group is pre-selected but you can change if needed</small>
          </div>

          <div class="col-md-6">
            <div class="form-floating mb-3">
              <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="10" required>
              <label for="quantity"><i class="fas fa-calculator"></i> Quantity (Units)</label>
            </div>
            <small class="text-muted">Number of blood units required (1-10)</small>
          </div>

          <div class="col-12">
            <div class="form-floating mb-3">
              <textarea class="form-control" id="remarks" name="remarks" style="height: 120px" placeholder="Medical reason or remarks"></textarea>
              <label for="remarks"><i class="fas fa-notes-medical"></i> Medical Reason / Remarks</label>
            </div>
            <small class="text-muted">Please provide details about why you need blood (surgery, emergency, treatment, etc.)</small>
          </div>

          <div class="col-12">
            <div class="alert alert-warning">
              <h6><i class="fas fa-exclamation-triangle"></i> Important Information:</h6>
              <ul class="mb-0">
                <li>Requests are reviewed by medical staff</li>
                <li>Approval depends on availability and medical necessity</li>
                <li>You will be notified via contact number provided</li>
                <li>Emergency requests are given priority</li>
              </ul>
            </div>
          </div>

          <div class="col-12 text-center">
            <button type="submit" name="form_data_submit" class="btn btn-submit btn-lg text-white">
              <i class="fas fa-paper-plane"></i> Submit Request
            </button>
            <a href="recipient_dashboard_new.php" class="btn btn-secondary btn-lg ms-2">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Blood Availability Info -->
   <?php /* ?>
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header bg-success text-white">
          <h5><i class="fas fa-database"></i> Current Blood Availability</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <?php
            $sql_inventory = "SELECT * FROM blood_inventory ORDER BY blood_group";
            $inventory_result = mysqli_query($_dbo->_conn, $sql_inventory);
            
            while ($inventory = $inventory_result->fetch_assoc()) {
                $availability_class = $inventory['quantity'] > 5 ? 'success' : ($inventory['quantity'] > 0 ? 'warning' : 'danger');
                echo '<div class="col-md-3 col-sm-6 mb-3">
                        <div class="card bg-'.$availability_class.' text-white">
                          <div class="card-body text-center">
                            <h4>'.$inventory['blood_group'].'</h4>
                            <h3>'.$inventory['quantity'].' Units</h3>
                            <small>Available</small>
                          </div>
                        </div>
                      </div>';
            }
            ?>
          </div>
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Note:</strong> Blood availability is updated in real-time. Request submission doesn't guarantee immediate availability.
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php */ ?>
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
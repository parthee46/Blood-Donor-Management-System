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
  <title>Blood Request - Blood Donor Management System</title>
  <?php include "inc/form_top_links.php"; ?>
  <style>
    body {
      background: linear-gradient(135deg, #f39c12, #e67e22);
      min-height: 100vh;
    }
    .main-container {
      padding: 20px;
    }
    .request-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .request-header {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      padding: 30px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="request-card">
          <div class="request-header">
            <h2><i class="fas fa-tint"></i> Blood Request Form</h2>
            <p class="mb-0">Request blood when you need it most</p>
            <div class="mt-3">
              <a href="recipient_dashboard.php" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Request Form -->
    <div class="row">
      <div class="col-md-8 mx-auto">
        <div class="card request-card">
          <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-plus-circle"></i> Submit Blood Request</h4>
          </div>
          <div class="card-body">
            <?php
            if (isset($_POST['request_submit'])) {
                $blood_group = $_dbo->clean_input($_POST['blood_group']);
                $quantity = $_dbo->clean_input($_POST['quantity']);
                $remarks = $_dbo->clean_input($_POST['remarks']);
                
                if (!empty($blood_group) && !empty($quantity)) {
                    $sql = "INSERT INTO blood_requests (recipient_id, blood_group, quantity, remarks, status) VALUES ($recipient_id, '$blood_group', $quantity, '$remarks', 'Pending')";
                    
                    if (mysqli_query($_dbo->_conn, $sql)) {
                        $_cf->alert_display('success', 'Blood request submitted successfully! We will review your request and notify you soon.');
                    } else {
                        $_cf->alert_display('danger', 'Failed to submit request. Please try again.');
                    }
                } else {
                    $_cf->alert_display('warning', 'Please fill all required fields!');
                }
            }
            ?>
            
            <!-- Current User Info -->
            <div class="alert alert-info">
              <h6><i class="fas fa-user"></i> Requesting for:</h6>
              <p class="mb-1"><strong>Name:</strong> <?php echo $recipient['name']; ?></p>
              <p class="mb-1"><strong>Your Blood Group:</strong> <span class="badge badge-primary"><?php echo $recipient['blood_group']; ?></span></p>
              <p class="mb-0"><strong>Contact:</strong> <?php echo $recipient['contact']; ?></p>
            </div>

            <form action="" method="post">
              <div class="form-group">
                <label for="blood_group">Blood Group Required <span class="text-danger">*</span></label>
                <select class="form-control" name="blood_group" id="blood_group" required>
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
                <small class="text-muted">Your blood group is pre-selected but you can change if needed</small>
              </div>

              <div class="form-group">
                <label for="quantity">Quantity (Units) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="quantity" id="quantity" min="1" max="10" required>
                <small class="text-muted">Number of blood units required (1-10)</small>
              </div>

              <div class="form-group">
                <label for="remarks">Medical Reason / Remarks</label>
                <textarea class="form-control" name="remarks" id="remarks" rows="4" placeholder="Please provide details about why you need blood (surgery, emergency, treatment, etc.)"></textarea>
                <small class="text-muted">Help us understand the urgency of your request</small>
              </div>

              <div class="alert alert-warning">
                <h6><i class="fas fa-exclamation-triangle"></i> Important Information:</h6>
                <ul class="mb-0">
                  <li>Requests are reviewed by medical staff</li>
                  <li>Approval depends on availability and medical necessity</li>
                  <li>You will be notified via contact number provided</li>
                  <li>Emergency requests are given priority</li>
                </ul>
              </div>

              <div class="form-group text-center">
                <button type="submit" name="request_submit" class="btn btn-warning btn-lg">
                  <i class="fas fa-paper-plane"></i> Submit Request
                </button>
                <a href="recipient_dashboard.php" class="btn btn-secondary btn-lg ml-2">
                  <i class="fas fa-times"></i> Cancel
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Blood Availability Info -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card request-card">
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
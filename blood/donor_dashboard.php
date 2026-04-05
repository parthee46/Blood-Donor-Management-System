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
$_ltd = new loadTableData;
$_lfd = new loadFormData;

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
  <title>Donor Dashboard - Blood Donor Management System</title>
  <?php include "inc/form_top_links.php"; ?>
  <style>
    body {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      min-height: 100vh;
    }
    .main-container {
      padding: 20px;
    }
    .donor-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .donor-header {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .status-active { color: #28a745; font-weight: bold; }
    .status-inactive { color: #dc3545; font-weight: bold; }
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
        <div class="donor-card">
          <div class="donor-header">
            <h2><i class="fas fa-user-circle"></i> Welcome, <?php echo $donor['name']; ?>!</h2>
            <p class="mb-0">Donor Dashboard | Blood Donor Management System</p>
            <div class="mt-3">
              <a href="donor_logout.php" class="btn btn-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Donor Information -->
    <div class="row">
      <div class="col-md-6">
        <div class="card donor-card">
          <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-id-card"></i> My Information</h4>
          </div>
          <div class="card-body">
            <table class="table table-borderless">
              <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo $donor['name']; ?></td>
              </tr>
              <tr>
                <td><strong>Blood Group:</strong></td>
                <td>
                  <?php 
                  $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($donor['blood_group']));
                  ?>
                  <span class="badge blood-group-badge bg-<?php echo $blood_class; ?> p-2"><?php echo $donor['blood_group']; ?></span>
                </td>
              </tr>
              <tr>
                <td><strong>Age:</strong></td>
                <td><?php echo $donor['age']; ?> years</td>
              </tr>
              <tr>
                <td><strong>Gender:</strong></td>
                <td><?php echo $donor['gender']; ?></td>
              </tr>
              <tr>
                <td><strong>Contact:</strong></td>
                <td><?php echo $donor['contact']; ?></td>
              </tr>
              <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo $donor['email']; ?></td>
              </tr>
              <tr>
                <td><strong>Status:</strong></td>
                <td><span class="status-<?php echo strtolower($donor['status']); ?>"><?php echo $donor['status']; ?></span></td>
              </tr>
              <tr>
                <td><strong>Registered:</strong></td>
                <td><?php echo $_cf->date_format1($donor['date_registered']); ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card donor-card">
          <div class="card-header bg-info text-white">
            <h4><i class="fas fa-tint"></i> Donation Status</h4>
          </div>
          <div class="card-body">
            <div class="alert <?php echo $can_donate ? 'can-donate' : 'cannot-donate'; ?> text-center">
              <?php if ($can_donate): ?>
                <h5 class="text-success"><i class="fas fa-check-circle"></i> You Can Donate!</h5>
                <p>You are eligible to donate blood now.</p>
                <a href="tel:+91-1234-567890" class="btn btn-success">
                  <i class="fas fa-phone"></i> Call Blood Bank
                </a>
              <?php else: ?>
                <h5 class="text-danger"><i class="fas fa-times-circle"></i> Cannot Donate Yet</h5>
                <p>You need to wait <?php echo 56 - (new DateTime())->diff(new DateTime($donor['last_donation']))->days; ?> more days.</p>
              <?php endif; ?>
            </div>
            
            <table class="table table-borderless">
              <tr>
                <td><strong>Last Donation:</strong></td>
                <td>
                  <?php 
                  if ($donor['last_donation']) {
                      echo $_cf->date_format1($donor['last_donation']);
                      echo "<br><small class='text-muted'>($days_since)</small>";
                  } else {
                      echo "Never donated";
                  }
                  ?>
                </td>
              </tr>
              <tr>
                <td><strong>Blood Type Compatible With:</strong></td>
                <td>
                  <?php
                  $compatible_groups = [];
                  foreach($_lfd->blood_groups() as $bg => $label) {
                      if($_cf->blood_compatibility_check($donor['blood_group'], $bg)) {
                          $compatible_groups[] = $bg;
                      }
                  }
                  echo implode(', ', $compatible_groups);
                  ?>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Blood Bank Information -->
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card donor-card">
          <div class="card-header bg-warning text-white">
            <h4><i class="fas fa-hospital"></i> Blood Bank Information</h4>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h5>Contact Information:</h5>
                <ul class="list-unstyled">
                  <li><i class="fas fa-phone text-primary"></i> <strong>Emergency:</strong> +91-1234-567890</li>
                  <li><i class="fas fa-phone text-success"></i> <strong>Blood Bank:</strong> +91-0987-654321</li>
                  <li><i class="fas fa-envelope text-info"></i> <strong>Email:</strong> info@bloodbank.com</li>
                  <li><i class="fas fa-map-marker-alt text-danger"></i> <strong>Address:</strong> 123 Health Street, Chennai, Tamil Nadu</li>
                </ul>
              </div>
              <div class="col-md-6">
                <h5>Donation Guidelines:</h5>
                <ul>
                  <li>Minimum age: 18 years</li>
                  <li>Minimum weight: 50 kg</li>
                  <li>Wait 56 days between donations</li>
                  <li>Stay hydrated before donation</li>
                  <li>Eat iron-rich foods</li>
                  <li>Get adequate rest</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Current Blood Inventory -->
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card donor-card">
          <div class="card-header bg-secondary text-white">
            <h4><i class="fas fa-chart-bar"></i> Current Blood Inventory</h4>
          </div>
          <div class="card-body">
            <div class="row">
              <?php
              $inventory_sql = "SELECT * FROM blood_inventory ORDER BY blood_group";
              $inventory_result = mysqli_query($_dbo->_conn, $inventory_sql);
              while($inv = $inventory_result->fetch_assoc()) {
                  $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($inv['blood_group']));
                  $status_class = $inv['quantity'] > 5 ? 'success' : ($inv['quantity'] > 2 ? 'warning' : 'danger');
              ?>
              <div class="col-md-3 mb-3">
                <div class="card border-<?php echo $status_class; ?>">
                  <div class="card-body text-center">
                    <span class="badge blood-group-badge bg-<?php echo $blood_class; ?> p-2"><?php echo $inv['blood_group']; ?></span>
                    <h5 class="mt-2"><?php echo $inv['quantity']; ?> Units</h5>
                  </div>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "inc/form_bottom_links.php"; ?>
</body>
</html>
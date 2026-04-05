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
$_ltd = new loadTableData;
$_lfd = new loadFormData;

// Get recipient information
$recipient_id = $_SESSION['recipient_id'];
$sql_recipient = "SELECT * FROM recipients WHERE id=$recipient_id LIMIT 1";
$recipient_result = mysqli_query($_dbo->_conn, $sql_recipient);
$recipient = $recipient_result->fetch_assoc();

// Get recipient's blood requests
$sql_requests = "SELECT * FROM blood_requests WHERE recipient_id=$recipient_id ORDER BY id DESC";
$requests_result = mysqli_query($_dbo->_conn, $sql_requests);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recipient Dashboard - Blood Donor Management System</title>
  <?php include "inc/form_top_links.php"; ?>
  <style>
    body {
      background: linear-gradient(135deg, #f39c12, #e67e22);
      min-height: 100vh;
    }
    .main-container {
      padding: 20px;
    }
    .recipient-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .recipient-header {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .status-active { color: #28a745; font-weight: bold; }
    .status-inactive { color: #dc3545; font-weight: bold; }
  </style>
</head>
<body>

<div class="main-container">
  <div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="recipient-card">
          <div class="recipient-header">
            <h2><i class="fas fa-user-injured"></i> Welcome, <?php echo $recipient['name']; ?>!</h2>
            <p class="mb-0">Recipient Dashboard | Blood Donor Management System</p>
            <div class="mt-3">
              <a href="recipient_logout.php" class="btn btn-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recipient Information -->
    <div class="row">
      <div class="col-md-6">
        <div class="card recipient-card">
          <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-id-card"></i> My Information</h4>
          </div>
          <div class="card-body">
            <table class="table table-borderless">
              <tr>
                <td><strong>Name:</strong></td>
                <td><?php echo $recipient['name']; ?></td>
              </tr>
              <tr>
                <td><strong>Blood Group:</strong></td>
                <td>
                  <?php 
                  $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($recipient['blood_group']));
                  ?>
                  <span class="badge blood-group-badge bg-<?php echo $blood_class; ?> p-2"><?php echo $recipient['blood_group']; ?></span>
                </td>
              </tr>
              <tr>
                <td><strong>Age:</strong></td>
                <td><?php echo $recipient['age']; ?> years</td>
              </tr>
              <tr>
                <td><strong>Contact:</strong></td>
                <td><?php echo $recipient['contact']; ?></td>
              </tr>
              <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo $recipient['email']; ?></td>
              </tr>
              <tr>
                <td><strong>Status:</strong></td>
                <td><span class="status-<?php echo strtolower($recipient['status']); ?>"><?php echo $recipient['status']; ?></span></td>
              </tr>
              <tr>
                <td><strong>Registered:</strong></td>
                <td><?php echo $_cf->date_format1($recipient['request_date']); ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card recipient-card">
          <div class="card-header bg-info text-white">
            <h4><i class="fas fa-tint"></i> Blood Information</h4>
          </div>
          <div class="card-body">
            <table class="table table-borderless">
              <tr>
                <td><strong>Can Receive From:</strong></td>
                <td>
                  <?php
                  $can_receive_from = [];
                  foreach($_lfd->blood_groups() as $bg => $label) {
                      if($_cf->blood_compatibility_check($bg, $recipient['blood_group'])) {
                          $can_receive_from[] = $bg;
                      }
                  }
                  echo implode(', ', $can_receive_from);
                  ?>
                </td>
              </tr>
              <tr>
                <td><strong>Current Availability:</strong></td>
                <td>
                  <?php
                  $availability_sql = "SELECT quantity FROM blood_inventory WHERE blood_group='{$recipient['blood_group']}' LIMIT 1";
                  $availability_result = mysqli_query($_dbo->_conn, $availability_sql);
                  if ($availability_result && $availability_result->num_rows > 0) {
                      $availability = $availability_result->fetch_assoc();
                      $quantity = $availability['quantity'];
                      $status_class = $quantity > 5 ? 'success' : ($quantity > 2 ? 'warning' : 'danger');
                      echo "<span class='badge badge-$status_class'>$quantity Units Available</span>";
                  } else {
                      echo "<span class='badge badge-danger'>Not Available</span>";
                  }
                  ?>
                </td>
              </tr>
            </table>
            
            <div class="text-center mt-3">
              <a href="blood_request_add.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Request Blood
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- My Blood Requests -->
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card recipient-card">
          <div class="card-header bg-warning text-white">
            <h4><i class="fas fa-list"></i> My Blood Requests</h4>
          </div>
          <div class="card-body">
            <?php if ($requests_result && $requests_result->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Request ID</th>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Request Date</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($request = $requests_result->fetch_assoc()): 
                      $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($request['blood_group']));
                      $status_class = $request['status'] == 'Approved' ? 'success' : ($request['status'] == 'Pending' ? 'warning' : 'danger');
                  ?>
                  <tr>
                    <td>#<?php echo $request['id']; ?></td>
                    <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $request['blood_group']; ?></span></td>
                    <td><?php echo $request['quantity']; ?> Units</td>
                    <td><span class="badge badge-<?php echo $status_class; ?>"><?php echo $request['status']; ?></span></td>
                    <td><?php echo $_cf->date_format1($request['request_date']); ?></td>
                    <td><?php echo $request['remarks'] ? $request['remarks'] : '-'; ?></td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center">
              <h5>No Blood Requests Yet</h5>
              <p>You haven't made any blood requests. Click the button above to request blood.</p>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Emergency Contacts -->
    <div class="row mt-4">
      <div class="col-md-12">
        <div class="card recipient-card">
          <div class="card-header bg-danger text-white">
            <h4><i class="fas fa-phone"></i> Emergency Contacts</h4>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h5>Blood Bank Contacts:</h5>
                <ul class="list-unstyled">
                  <li><i class="fas fa-phone text-danger"></i> <strong>Emergency:</strong> <a href="tel:+91-1234-567890">+91-1234-567890</a></li>
                  <li><i class="fas fa-phone text-primary"></i> <strong>Blood Bank:</strong> <a href="tel:+91-0987-654321">+91-0987-654321</a></li>
                  <li><i class="fas fa-envelope text-info"></i> <strong>Email:</strong> <a href="mailto:emergency@bloodbank.com">emergency@bloodbank.com</a></li>
                </ul>
              </div>
              <div class="col-md-6">
                <h5>Important Information:</h5>
                <ul>
                  <li>Call immediately for emergency blood needs</li>
                  <li>Have your blood group and quantity ready</li>
                  <li>Provide accurate contact information</li>
                  <li>Keep this page bookmarked for quick access</li>
                </ul>
              </div>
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
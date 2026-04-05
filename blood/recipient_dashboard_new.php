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
$_lfd = new loadFormData;

// Get recipient information
$recipient_id = $_SESSION['recipient_id'];
$sql_recipient = "SELECT * FROM recipients WHERE id=$recipient_id LIMIT 1";
$recipient_result = mysqli_query($_dbo->_conn, $sql_recipient);
$recipient = $recipient_result->fetch_assoc();

// Get recipient's blood requests
$sql_requests = "SELECT * FROM blood_requests WHERE recipient_id=$recipient_id ORDER BY id DESC LIMIT 5";
$requests_result = mysqli_query($_dbo->_conn, $sql_requests);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recipient Dashboard - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .dashboard-header {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
      color: #ff6b6b !important;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container">
    <a class="navbar-brand nav-brand" href="#">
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

<div class="dashboard-header">
  <div class="container text-center">
    <h1><i class="fas fa-user-injured"></i> Recipient Dashboard</h1>
    <p class="lead mb-0">Manage your blood requests and find donors</p>
  </div>
</div>

<div class="container">
  <!-- Quick Stats -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);">
          <i class="fas fa-tint"></i>
        </div>
        <h5>Blood Group</h5>
        <h3 class="text-primary"><?php echo $recipient['blood_group']; ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
          <i class="fas fa-clipboard-list"></i>
        </div>
        <h5>Total Requests</h5>
        <h3 class="text-success">
          <?php
          $count_sql = "SELECT COUNT(*) as total FROM blood_requests WHERE recipient_id=$recipient_id";
          $count_result = mysqli_query($_dbo->_conn, $count_sql);
          $count = $count_result->fetch_assoc();
          echo $count['total'];
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <i class="fas fa-clock"></i>
        </div>
        <h5>Last Request</h5>
        <p class="mb-0">
          <?php
          $last_request_sql = "SELECT request_date FROM blood_requests WHERE recipient_id=$recipient_id ORDER BY id DESC LIMIT 1";
          $last_request_result = mysqli_query($_dbo->_conn, $last_request_sql);
          if ($last_request_result && $last_request_result->num_rows > 0) {
              $last_request = $last_request_result->fetch_assoc();
              echo $_cf->date_format1($last_request['request_date']);
          } else {
              echo "No requests yet";
          }
          ?>
        </p>
      </div>
    </div>
  </div>

  <!-- Main Features -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);">
          <i class="fas fa-plus-circle"></i>
        </div>
        <h5>Request Blood</h5>
        <p class="text-muted mb-3">Submit a new blood request for your medical needs</p>
        <a href="blood_request_form.php" class="btn btn-primary-custom text-white">
          <i class="fas fa-plus"></i> New Request
        </a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
          <i class="fas fa-search"></i>
        </div>
        <h5>Find Donors</h5>
        <p class="text-muted mb-3">Search for blood donors in your area</p>
        <a href="donor_search1.php" class="btn btn-success-custom text-white">
          <i class="fas fa-search"></i> Search Donors
        </a>
      </div>
    </div>
    <?php /* ?>
    <div class="col-md-4">
      <div class="feature-card">
        <div class="feature-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
          <i class="fas fa-database"></i>
        </div>
        <h5>Blood Availability</h5>
        <p class="text-muted mb-3">Check current blood bank inventory</p>
        <button class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#availabilityModal">
          <i class="fas fa-eye"></i> Check Stock
        </button>
      </div>
    </div>
    <?php */ ?>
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
              <td><?php echo $recipient['name']; ?></td>
            </tr>
            <tr>
              <td><strong>Age:</strong></td>
              <td><?php echo $recipient['age']; ?> years</td>
            </tr>
            <tr>
              <td><strong>Blood Group:</strong></td>
              <td><span class="badge bg-danger"><?php echo $recipient['blood_group']; ?></span></td>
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
              <td><span class="badge bg-success"><?php echo $recipient['status']; ?></span></td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="dashboard-card">
        <div class="card-header bg-warning text-white">
          <h5><i class="fas fa-list"></i> Recent Requests</h5>
        </div>
        <div class="card-body">
          <?php if ($requests_result && $requests_result->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($request = $requests_result->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo $_cf->date_format1($request['request_date']); ?></td>
                      <td><?php echo $request['blood_group']; ?></td>
                      <td><?php echo $request['quantity']; ?> units</td>
                      <td>
                        <?php
                        $status_class = '';
                        switch($request['status']) {
                            case 'Pending': $status_class = 'warning'; break;
                            case 'Approved': $status_class = 'success'; break;
                            case 'Rejected': $status_class = 'danger'; break;
                            default: $status_class = 'secondary';
                        }
                        ?>
                        <span class="badge bg-<?php echo $status_class; ?>"><?php echo $request['status']; ?></span>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="alert alert-info">
              <i class="fas fa-info-circle"></i> No blood requests found. <a href="blood_request_form.php">Submit your first request</a>.
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Blood Availability Modal -->
<div class="modal fade" id="availabilityModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Current Blood Availability</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <?php
          $inventory_sql = "SELECT * FROM blood_inventory ORDER BY blood_group";
          $inventory_result = mysqli_query($_dbo->_conn, $inventory_sql);
          
          if ($inventory_result && $inventory_result->num_rows > 0) {
              while ($inventory = $inventory_result->fetch_assoc()) {
                  $availability_class = $inventory['quantity'] > 5 ? 'success' : ($inventory['quantity'] > 0 ? 'warning' : 'danger');
                  echo '<div class="col-md-3 col-sm-6 mb-3">
                          <div class="card bg-'.$availability_class.' text-white text-center">
                            <div class="card-body">
                              <h4>'.$inventory['blood_group'].'</h4>
                              <h3>'.$inventory['quantity'].'</h3>
                              <small>Units Available</small>
                            </div>
                          </div>
                        </div>';
              }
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
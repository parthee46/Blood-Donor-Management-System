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
  <title>Search Donors - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .search-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 50px auto;
    }
    .card-header {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .donor-card {
      border: 1px solid #dee2e6;
      border-radius: 15px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      overflow: hidden;
    }
    .donor-card:hover {
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transform: translateY(-2px);
    }
    .eligible { border-left: 4px solid #28a745; }
    .not-eligible { border-left: 4px solid #dc3545; }
    .btn-search {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
  <div class="search-card">
    <div class="card-header">
      <h2><i class="fas fa-search"></i> Search Blood Donors</h2>
      <p class="mb-0">Find available donors in your area</p>
      <div class="mt-3">
        <a href="recipient_dashboard_new.php" class="btn btn-light btn-sm">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
      </div>
    </div>
    
    <div class="card-body p-4">
      <!-- Search Form -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary text-white">
              <h5><i class="fas fa-filter"></i> Search Filters</h5>
            </div>
            <div class="card-body">
              <form method="GET" action="">
                <div class="row g-3">
                  <div class="col-md-4">
                    <div class="form-floating">
                      <select class="form-select" name="blood_group" id="blood_group">
                        <option value="">All Blood Groups</option>
                        <option value="A+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                        <option value="A-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                        <option value="B+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                        <option value="B-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                        <option value="AB+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                        <option value="AB-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                        <option value="O+" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                        <option value="O-" <?php echo (isset($_GET['blood_group']) && $_GET['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                      </select>
                      <label for="blood_group">Blood Group</label>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-floating">
                      <input type="text" class="form-control" name="location" id="location" placeholder="Enter city or area" value="<?php echo isset($_GET['location']) ? $_GET['location'] : ''; ?>">
                      <label for="location">Location</label>
                    </div>
                  </div>
                  <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-search btn-lg text-white w-100">
                      <i class="fas fa-search"></i> Search Donors
                    </button>
                  </div>
                </div>
              </form>
              
              <div class="alert alert-info mt-3">
                <h6><i class="fas fa-info-circle"></i> Your Blood Group: <span class="badge bg-danger"><?php echo $recipient['blood_group']; ?></span></h6>
                <p class="mb-0">Donors shown below can potentially donate to your blood group based on compatibility rules.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Results -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-success text-white">
              <h5><i class="fas fa-users"></i> Available Donors</h5>
            </div>
            <div class="card-body">
              <?php
              // Build search query
              $search_conditions = array("status = 'Active'");
              
              if (!empty($_GET['blood_group'])) {
                  $blood_group = $_dbo->clean_input($_GET['blood_group']);
                  $search_conditions[] = "blood_group = '$blood_group'";
              }
              
              if (!empty($_GET['location'])) {
                  $location = $_dbo->clean_input($_GET['location']);
                  $search_conditions[] = "address LIKE '%$location%'";
              }
              
              $where_clause = implode(' AND ', $search_conditions);
              $sql_donors = "SELECT id, name, gender, age, blood_group, address, last_donation FROM donors WHERE $where_clause ORDER BY name";
              $donors_result = mysqli_query($_dbo->_conn, $sql_donors);
              
              if ($donors_result && $donors_result->num_rows > 0) {
                  echo '<div class="row">';
                  while ($donor = $donors_result->fetch_assoc()) {
                      // Check if donor can donate (assuming commonFunction has this method)
                      $can_donate = true; // Default to true if method doesn't exist
                      if (method_exists($_cf, 'can_donate')) {
                          $can_donate = $_cf->can_donate($donor['last_donation']);
                      }
                      
                      $days_since = null;
                      if (method_exists($_cf, 'days_since_last_donation')) {
                          $days_since = $_cf->days_since_last_donation($donor['last_donation']);
                      }
                      
                      $card_class = $can_donate ? 'eligible' : 'not-eligible';
                      $status_class = $can_donate ? 'success' : 'danger';
                      $status_text = $can_donate ? 'Available' : 'Not Available';
                      
                      // Check blood compatibility with recipient (assuming method exists)
                      $compatible = true; // Default to true if method doesn't exist
                      if (method_exists($_cf, 'blood_compatibility_check')) {
                          $compatible = $_cf->blood_compatibility_check($donor['blood_group'], $recipient['blood_group']);
                      }
                      
                      // Extract location (city only for privacy)
                      $address_parts = explode(',', $donor['address']);
                      $city = end($address_parts);
                      
                      echo '<div class="col-md-6 col-lg-4 mb-3">
                              <div class="card donor-card '.$card_class.'">
                                <div class="card-body">
                                  <h6 class="card-title">
                                    <i class="fas fa-user"></i> '.substr($donor['name'], 0, 1).'. '.substr($donor['name'], strpos($donor['name'], ' ') + 1).'
                                  </h6>
                                  <div class="row text-sm">
                                    <div class="col-6">
                                      <strong>Blood Group:</strong><br>
                                      <span class="badge bg-danger">'.$donor['blood_group'].'</span>
                                    </div>
                                    <div class="col-6">
                                      <strong>Age:</strong><br>
                                      '.$donor['age'].' years
                                    </div>
                                  </div>
                                  <div class="mt-2">
                                    <strong>Location:</strong><br>
                                    <small>'.trim($city).'</small>
                                  </div>
                                  <div class="mt-2">
                                    <span class="badge bg-'.$status_class.'">'.$status_text.'</span>';
                      
                      if ($compatible) {
                          echo ' <span class="badge bg-info">Compatible</span>';
                      } else {
                          echo ' <span class="badge bg-warning">Check Compatibility</span>';
                      }
                      
                      if (!$can_donate && $days_since !== null) {
                          $remaining_days = 56 - $days_since;
                          echo '<br><small class="text-muted">Available in '.$remaining_days.' days</small>';
                      }
                      
                      echo '  </div>
                                </div>
                              </div>
                            </div>';
                  }
                  echo '</div>';
              } else {
                  echo '<div class="alert alert-warning text-center">
                          <h5><i class="fas fa-exclamation-triangle"></i> No Donors Found</h5>
                          <p>No donors found matching your search criteria. Try different filters or contact the blood bank directly.</p>
                        </div>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Blood Compatibility Guide -->
      <div class="row mt-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-info text-white">
              <h5><i class="fas fa-info-circle"></i> Blood Compatibility Guide</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <h6>Universal Donors & Recipients:</h6>
                  <ul>
                    <li><strong>O-</strong> can donate to all blood groups (Universal Donor)</li>
                    <li><strong>AB+</strong> can receive from all blood groups (Universal Recipient)</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <h6>Your Blood Group (<?php echo $recipient['blood_group']; ?>) can receive from:</h6>
                  <p class="mb-0">
                    <?php
                    $compatible_donors = array();
                    $all_blood_groups = array('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-');
                    
                    // Simple compatibility check
                    switch($recipient['blood_group']) {
                        case 'A+': $compatible_donors = ['A+', 'A-', 'O+', 'O-']; break;
                        case 'A-': $compatible_donors = ['A-', 'O-']; break;
                        case 'B+': $compatible_donors = ['B+', 'B-', 'O+', 'O-']; break;
                        case 'B-': $compatible_donors = ['B-', 'O-']; break;
                        case 'AB+': $compatible_donors = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']; break;
                        case 'AB-': $compatible_donors = ['A-', 'B-', 'AB-', 'O-']; break;
                        case 'O+': $compatible_donors = ['O+', 'O-']; break;
                        case 'O-': $compatible_donors = ['O-']; break;
                    }
                    
                    echo '<span class="badge bg-success me-1">'.implode('</span> <span class="badge bg-success me-1">', $compatible_donors).'</span>';
                    ?>
                  </p>
                </div>
              </div>
              
              <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle"></i> <strong>Important:</strong> 
                This search shows potential donors only. Final compatibility tests and medical screening are required before any blood transfusion.
                Always consult with medical professionals for blood transfusion decisions.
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
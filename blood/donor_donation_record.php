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
  <title>Record Donation - Blood Donor Management System</title>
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
            <h2><i class="fas fa-heart"></i> Record Blood Donation</h2>
            <p class="mb-0">Update your donation history</p>
            <div class="mt-3">
              <a href="donor_dashboard.php" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Eligibility Check -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card donation-card">
          <div class="card-header <?php echo $can_donate ? 'bg-success' : 'bg-danger'; ?> text-white">
            <h4>
              <i class="fas <?php echo $can_donate ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i> 
              Donation Eligibility Status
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
                <h5><i class="fas fa-thumbs-down text-danger"></i> You are not yet eligible to donate</h5>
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

    <!-- Donation Form -->
    <div class="row">
      <div class="col-md-8 mx-auto">
        <div class="card donation-card">
          <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-plus-circle"></i> Record New Donation</h4>
          </div>
          <div class="card-body">
            <?php
            if (isset($_POST['donation_submit'])) {
                $donation_date = $_dbo->clean_input($_POST['donation_date']);
                $donation_location = $_dbo->clean_input($_POST['donation_location']);
                $quantity_donated = $_dbo->clean_input($_POST['quantity_donated']);
                $remarks = $_dbo->clean_input($_POST['remarks']);
                
                if (!empty($donation_date)) {
                    // Check if donation date is not in future
                    if (strtotime($donation_date) <= strtotime(date('Y-m-d'))) {
                        // Start transaction for data consistency
                        mysqli_begin_transaction($_dbo->_conn);
                        
                        try {
                            // Update donor's last donation date
                            $sql_update_donor = "UPDATE donors SET last_donation = '$donation_date' WHERE id = $donor_id";
                            
                            if (!mysqli_query($_dbo->_conn, $sql_update_donor)) {
                                throw new Exception('Failed to update donor record');
                            }
                            
                            // Check if donations table exists and insert detailed record
                            $table_check = mysqli_query($_dbo->_conn, "SHOW TABLES LIKE 'donations'");
                            if ($table_check && $table_check->num_rows > 0) {
                                $sql_insert_donation = "INSERT INTO donations (donor_id, donation_date, donation_location, quantity_donated, remarks, status) 
                                                       VALUES ($donor_id, '$donation_date', '$donation_location', $quantity_donated, '$remarks', 'Recorded')";
                                
                                if (!mysqli_query($_dbo->_conn, $sql_insert_donation)) {
                                    throw new Exception('Failed to insert donation record');
                                }
                            }
                            
                            // Commit transaction
                            mysqli_commit($_dbo->_conn);
                            $_cf->alert_display('success', 'Donation recorded successfully! Thank you for saving lives.');
                            
                            // Refresh donor data
                            $donor_result = mysqli_query($_dbo->_conn, $sql_donor);
                            $donor = $donor_result->fetch_assoc();
                            $can_donate = $_cf->can_donate($donor['last_donation']);
                            $days_since = $_cf->days_since_last_donation($donor['last_donation']);
                            
                        } catch (Exception $e) {
                            // Rollback transaction on error
                            mysqli_rollback($_dbo->_conn);
                            $_cf->alert_display('danger', 'Failed to record donation. Please try again.');
                        }
                    } else {
                        $_cf->alert_display('warning', 'Donation date cannot be in the future!');
                    }
                } else {
                    $_cf->alert_display('warning', 'Please select donation date!');
                }
            }
            ?>
            
            <!-- Current Donor Info -->
            <div class="alert alert-info">
              <h6><i class="fas fa-user"></i> Donor Information:</h6>
              <p class="mb-1"><strong>Name:</strong> <?php echo $donor['name']; ?></p>
              <p class="mb-1"><strong>Blood Group:</strong> <span class="badge badge-primary"><?php echo $donor['blood_group']; ?></span></p>
              <p class="mb-1"><strong>Last Donation:</strong> 
                <?php echo $donor['last_donation'] ? date('d-m-Y', strtotime($donor['last_donation'])) : 'No previous donation recorded'; ?>
              </p>
            </div>

            <?php if (!$can_donate): ?>
            <div class="alert alert-warning">
              <i class="fas fa-exclamation-triangle"></i> <strong>Note:</strong> 
              You are recording a donation but haven't met the 56-day gap requirement. 
              Please ensure this is a valid donation authorized by medical professionals.
            </div>
            <?php endif; ?>

            <form action="" method="post">
              <div class="form-group">
                <label for="donation_date">Donation Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control" name="donation_date" id="donation_date" 
                       max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
                <small class="text-muted">Date when you donated blood</small>
              </div>

              <div class="form-group">
                <label for="donation_location">Donation Location</label>
                <input type="text" class="form-control" name="donation_location" id="donation_location" 
                       placeholder="Hospital/Blood Bank/Camp name">
                <small class="text-muted">Where did you donate blood? (Optional)</small>
              </div>

              <div class="form-group">
                <label for="quantity_donated">Quantity Donated (ml)</label>
                <select class="form-control" name="quantity_donated" id="quantity_donated">
                  <option value="450">450 ml (Standard)</option>
                  <option value="350">350 ml (Reduced)</option>
                  <option value="500">500 ml (Maximum)</option>
                </select>
                <small class="text-muted">Standard donation is 450ml</small>
              </div>

              <div class="form-group">
                <label for="remarks">Additional Notes</label>
                <textarea class="form-control" name="remarks" id="remarks" rows="3" 
                          placeholder="Any additional notes about the donation..."></textarea>
                <small class="text-muted">Optional notes (e.g., voluntary camp, emergency donation, etc.)</small>
              </div>

              <div class="alert alert-success">
                <h6><i class="fas fa-heart"></i> Thank You for Donating!</h6>
                <ul class="mb-0">
                  <li>Your donation can save up to 3 lives</li>
                  <li>Your body will replenish the blood within 24-48 hours</li>
                  <li>Regular donation helps maintain your health</li>
                  <li>You're making a real difference in someone's life</li>
                </ul>
              </div>

              <div class="form-group text-center">
                <button type="submit" name="donation_submit" class="btn btn-success btn-lg">
                  <i class="fas fa-heart"></i> Record Donation
                </button>
                <a href="donor_dashboard.php" class="btn btn-secondary btn-lg ml-2">
                  <i class="fas fa-times"></i> Cancel
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation Guidelines -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card donation-card">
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
</div>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>

</body>
</html>
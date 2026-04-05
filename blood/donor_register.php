<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donor Registration - Blood Donor Management System</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="css/adminlte.min.css">
  <style>
    .register-page {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .card-header {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      border-radius: 15px 15px 0 0;
    }
    .register-logo {
      color: white;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .btn-success {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      border: none;
      border-radius: 25px;
    }
    .btn-success:hover {
      background: linear-gradient(135deg, #27ae60, #229954);
    }
  </style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <b>Blood Donor</b><br>Management System
  </div>
  
  <div class="card">
    <div class="card-header text-center">
      <h4><i class="fas fa-heart"></i> Donor Registration</h4>
    </div>
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register to become a life-saving blood donor</p>

      <?php
      session_start();
      include "lib/autoload.php";
      
      $_dbo = new dbOperation;
      $_cf = new commonFunction;
      
      if (isset($_POST['register_submit'])) {
          $name = $_dbo->clean_input($_POST['name']);
          $gender = $_dbo->clean_input($_POST['gender']);
          $age = $_dbo->clean_input($_POST['age']);
          $blood_group = $_dbo->clean_input($_POST['blood_group']);
          $contact = $_dbo->clean_input($_POST['contact']);
          $email = $_dbo->clean_input($_POST['email']);
          $address = $_dbo->clean_input($_POST['address']);
          $last_donation = !empty($_POST['last_donation']) ? $_dbo->clean_input($_POST['last_donation']) : 'NULL';
          
          if (!empty($name) && !empty($gender) && !empty($age) && !empty($blood_group) && !empty($contact) && !empty($email) && !empty($address)) {
              // Check if email already exists
              $_where_count = array('email' => $email);
              
              if($_dbo->count_record("donors", $_where_count) < 1) {
                  if ($last_donation == 'NULL') {
                      $sql = "INSERT INTO donors (name, gender, age, blood_group, contact, email, address, last_donation, status) VALUES ('$name', '$gender', $age, '$blood_group', '$contact', '$email', '$address', NULL, 'Active')";
                  } else {
                      $sql = "INSERT INTO donors (name, gender, age, blood_group, contact, email, address, last_donation, status) VALUES ('$name', '$gender', $age, '$blood_group', '$contact', '$email', '$address', '$last_donation', 'Active')";
                  }
                  
                  if (mysqli_query($_dbo->_conn, $sql)) {
                      $_cf->alert_display('success', 'Registration successful! You can now login with your credentials.');
                  } else {
                      $_cf->alert_display('danger', 'Registration failed. Please try again.');
                  }
              } else {
                  $_cf->alert_display('warning', 'A donor with this email already exists.');
              }
          } else {
              $_cf->alert_display('warning', 'Please fill all required fields!');
          }
      }
      ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="name" placeholder="Full Name" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <select class="form-control" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-venus-mars"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="number" class="form-control" name="age" placeholder="Age" min="18" max="65" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-birthday-cake"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <select class="form-control" name="blood_group" required>
            <option value="">Select Blood Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-tint"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="contact" placeholder="Contact Number" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="email" class="form-control" name="email" placeholder="Email Address" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <textarea class="form-control" name="address" placeholder="Address" rows="3" required></textarea>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-map-marker-alt"></span>
            </div>
          </div>
        </div>
        
        <div class="input-group mb-3">
          <input type="date" class="form-control" name="last_donation" placeholder="Last Donation Date (Optional)">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-calendar-alt"></span>
            </div>
          </div>
        </div>
        <small class="text-muted mb-3 d-block">Leave blank if this is your first donation</small>
        
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agree_terms" required>
              <label for="agree_terms">
                I agree to the <a href="#">terms</a> and confirm I'm healthy
              </label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" name="register_submit" class="btn btn-success btn-block">Register</button>
          </div>
        </div>
      </form>

      <div class="mt-4 text-center">
        <div class="alert alert-info">
          <h6><i class="fas fa-info-circle"></i> Donor Requirements:</h6>
          <p class="mb-1">• Age: 18-65 years</p>
          <p class="mb-1">• Weight: Minimum 50 kg</p>
          <p class="mb-1">• Good health condition</p>
          <p class="mb-0">• No major illness history</p>
        </div>
      </div>
      
      <div class="mt-3 text-center">
        <a href="donor_login.php" class="btn btn-outline-primary btn-sm">Already have account? Login</a>
        <a href="recipient_register.php" class="btn btn-outline-warning btn-sm">Register as Recipient</a>
      </div>
      
      <div class="mt-3 text-center">
        <small class="text-muted">
          <i class="fas fa-shield-alt"></i> Secure Registration Portal<br>
          Version 1.0 &copy; 2025
        </small>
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
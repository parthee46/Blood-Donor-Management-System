<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recipient Registration - Blood Donor Management System</title>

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
      background: linear-gradient(135deg, #f39c12, #e67e22);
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
    .btn-warning {
      background: linear-gradient(135deg, #f39c12, #e67e22);
      border: none;
      border-radius: 25px;
    }
    .btn-warning:hover {
      background: linear-gradient(135deg, #e67e22, #d35400);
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
      <h4><i class="fas fa-user-injured"></i> Recipient Registration</h4>
    </div>
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register to request blood when needed</p>

      <?php
      session_start();
      include "lib/autoload.php";
      
      $_dbo = new dbOperation;
      $_cf = new commonFunction;
      
      if (isset($_POST['register_submit'])) {
          $name = $_dbo->clean_input($_POST['name']);
          $age = $_dbo->clean_input($_POST['age']);
          $blood_group = $_dbo->clean_input($_POST['blood_group']);
          $contact = $_dbo->clean_input($_POST['contact']);
          $email = $_dbo->clean_input($_POST['email']);
          $address = $_dbo->clean_input($_POST['address']);
          
          if (!empty($name) && !empty($age) && !empty($blood_group) && !empty($contact) && !empty($email) && !empty($address)) {
              // Check if email already exists
              $_where_count = array('email' => $email);
              
              if($_dbo->count_record("recipients", $_where_count) < 1) {
                  $sql = "INSERT INTO recipients (name, age, blood_group, contact, email, address, status) VALUES ('$name', $age, '$blood_group', '$contact', '$email', '$address', 'Active')";
                  
                  if (mysqli_query($_dbo->_conn, $sql)) {
                      $_cf->alert_display('success', 'Registration successful! You can now login with your credentials.');
                  } else {
                      $_cf->alert_display('danger', 'Registration failed. Please try again.');
                  }
              } else {
                  $_cf->alert_display('warning', 'A recipient with this email already exists.');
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
          <input type="number" class="form-control" name="age" placeholder="Age" min="1" max="100" required>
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
        
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agree_terms" required>
              <label for="agree_terms">
                I agree to the <a href="#">terms</a>
              </label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" name="register_submit" class="btn btn-warning btn-block">Register</button>
          </div>
        </div>
      </form>

      <div class="mt-4 text-center">
        <div class="alert alert-info">
          <h6><i class="fas fa-info-circle"></i> Registration Benefits:</h6>
          <p class="mb-1">• Request blood when needed</p>
          <p class="mb-1">• Track your request status</p>
          <p class="mb-0">• Search for available donors</p>
        </div>
      </div>
      
      <div class="mt-3 text-center">
        <a href="recipient_login.php" class="btn btn-outline-primary btn-sm">Already have account? Login</a>
        <a href="donor_register.php" class="btn btn-outline-success btn-sm">Register as Donor</a>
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
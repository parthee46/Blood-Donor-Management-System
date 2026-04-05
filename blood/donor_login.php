<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donor Login - Blood Donor Management System</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="css/adminlte.min.css">
  <style>
    .login-page {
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
    .login-logo {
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
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <b>Blood Donor</b><br>Management System
  </div>
  
  <div class="card">
    <div class="card-header text-center">
      <h4><i class="fas fa-heart"></i> Donor Login</h4>
    </div>
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to access your donor dashboard</p>

      <?php
      session_start();
      include "lib/autoload.php";
      
      $_dbo = new dbOperation;
      $_cf = new commonFunction;
      
      if (isset($_POST['login_submit'])) {
          $email = $_dbo->clean_input($_POST['email']);
          $contact = $_dbo->clean_input($_POST['contact']);
          
          if (!empty($email) && !empty($contact)) {
              $sql = "SELECT * FROM donors WHERE email='$email' AND contact='$contact' AND status='Active' LIMIT 1";
              $result = mysqli_query($_dbo->_conn, $sql);
              
              if ($result && $result->num_rows > 0) {
                  $donor = $result->fetch_assoc();
                  
                  $_SESSION['donor_id'] = $donor['id'];
                  $_SESSION['donor_name'] = $donor['name'];
                  $_SESSION['donor_email'] = $donor['email'];
                  $_SESSION['user_type'] = 'donor';
                  
                  header("Location: donor_dashboard.php");
                  exit;
              } else {
                  $_cf->alert_display('danger', 'Invalid credentials or account is inactive!');
              }
          } else {
              $_cf->alert_display('warning', 'Please enter both email and contact number!');
          }
      }
      ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="email" class="form-control" name="email" placeholder="Email Address" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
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
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" name="login_submit" class="btn btn-success btn-block">Sign In</button>
          </div>
        </div>
      </form>

      <div class="mt-4 text-center">
        <div class="alert alert-info">
          <h6><i class="fas fa-info-circle"></i> Donor Login:</h6>
          <p class="mb-1">Use your registered <strong>Email</strong> and <strong>Contact Number</strong></p>
          <p class="mb-0">Not registered? <a href="donor_add.php">Register as Donor</a></p>
        </div>
      </div>
      
      <div class="mt-3 text-center">
        <a href="login.php" class="btn btn-outline-primary btn-sm">Admin Login</a>
        <a href="recipient_login.php" class="btn btn-outline-warning btn-sm">Recipient Login</a>
      </div>
      
      <div class="mt-3 text-center">
        <small class="text-muted">
          <i class="fas fa-shield-alt"></i>  Blood Donor Portal<br>
          &copy; 2025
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
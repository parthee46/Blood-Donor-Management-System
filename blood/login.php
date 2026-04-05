<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Blood Donor Management System</title>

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
      background: linear-gradient(135deg, #e74c3c, #c0392b);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .card-header {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      border-radius: 15px 15px 0 0;
    }
    .login-logo {
      color: white;
      font-weight: bold;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .btn-primary {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      border: none;
      border-radius: 25px;
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #c0392b, #a93226);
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
      <h4><i class="fas fa-heart"></i> Admin Login</h4>
    </div>
    <div class="card-body login-card-body">
      <p class="login-box-msg">Sign in to access the blood bank system</p>

      <?php
      session_start();
      include "lib/autoload.php";
      
      $_dbo = new dbOperation;
      $_cf = new commonFunction;
      
      if (isset($_POST['login_submit'])) {
          $username = $_dbo->clean_input($_POST['username']);
          $password = $_dbo->clean_input($_POST['password']);
          
          if (!empty($username) && !empty($password)) {
              $sql = "SELECT * FROM admins WHERE username='$username' AND status='Active' LIMIT 1";
              $result = mysqli_query($_dbo->_conn, $sql);
              
              if ($result && $result->num_rows > 0) {
                  $user = $result->fetch_assoc();
                  
                  // For demo purposes, we'll use simple password check
                  // In production, use password_verify() with hashed passwords
                  if ($password === '123456' || password_verify($password, $user['password'])) {
                      $_SESSION['user_id'] = $user['id'];
                      $_SESSION['user_name'] = $user['full_name'];
                      $_SESSION['user_type'] = 'admin';
                      $_SESSION['username'] = $user['username'];
                      
                      header("Location: index.php");
                      exit;
                  } else {
                      $_cf->alert_display('danger', 'Invalid password!');
                  }
              } else {
                  $_cf->alert_display('danger', 'Invalid username or account is inactive!');
              }
          } else {
              $_cf->alert_display('warning', 'Please enter both username and password!');
          }
      }
      ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
             
            </div>
          </div>
          <div class="col-4">
            <button type="submit" name="login_submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
        </div>
      </form>

     
      
      <div class="mt-3 text-center">
        <small class="text-muted">
          <i class="fas fa-shield-alt"></i> Blood Bank Management System<br>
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
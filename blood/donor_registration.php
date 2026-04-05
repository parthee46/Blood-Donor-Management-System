<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donor Registration - Blood Donor Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .registration-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      overflow: hidden;
      margin: 50px auto;
      max-width: 700px;
    }
    .card-header {
      background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
      color: white;
      padding: 30px;
      text-align: center;
    }
    .form-floating label {
      color: #666;
    }
    .btn-register {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
    }
    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(17, 153, 142, 0.3);
    }
    .navbar {
      background: rgba(255,255,255,0.95) !important;
      backdrop-filter: blur(10px);
    }
    .nav-brand {
      font-weight: bold;
      color: #11998e !important;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light fixed-top">
  <div class="container">
    <a class="navbar-brand nav-brand" href="index.php">
      <i class="fas fa-heartbeat"></i> Blood Bank System
    </a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="donor_login.php">Login</a>
      <a class="nav-link" href="recipient_registration.php">Recipient Registration</a>
    </div>
  </div>
</nav>

<div class="container" style="margin-top: 100px;">
  <div class="registration-card">
    <div class="card-header">
      <h2><i class="fas fa-heart"></i> Donor Registration</h2>
      <p class="mb-0">Register to become a life-saving blood donor</p>
    </div>
    
    <div class="card-body p-4">
      <?php
      session_start();
      include "lib/autoload.php";
      
      $_dbo = new dbOperation;
      $_cf = new commonFunction;
      
      if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) {
          unset($_SESSION['form_token']);
          
          $name = $_dbo->clean_input($_POST["name"]);
          $gender = $_dbo->clean_input($_POST["gender"]);
          $age = $_dbo->clean_input($_POST["age"]);
          $blood_group = $_dbo->clean_input($_POST["blood_group"]);
          $contact = $_dbo->clean_input($_POST["contact"]);
          $email = $_dbo->clean_input($_POST["email"]);
          $address = $_dbo->clean_input($_POST["address"]);
          $last_donation = !empty($_POST['last_donation']) ? $_dbo->clean_input($_POST['last_donation']) : 'NULL';
          
          $_where_count = array('email' => $email);
          
          if ($last_donation == 'NULL') {
              $sql = "INSERT INTO `donors` (name, gender, age, blood_group, contact, email, address, last_donation, status) VALUES ('$name', '$gender', $age, '$blood_group', '$contact', '$email', '$address', NULL, 'Active')";
          } else {
              $sql = "INSERT INTO `donors` (name, gender, age, blood_group, contact, email, address, last_donation, status) VALUES ('$name', '$gender', $age, '$blood_group', '$contact', '$email', '$address', '$last_donation', 'Active')";
          }
          
          if($_dbo->count_record("donors", $_where_count) < 1) {
              if (mysqli_query($_dbo->_conn, $sql)) {
                  $_cf->alert_display("success", "Registration successful! You can now login with your credentials.");
              } else {
                  $emsg = "Error: " . mysqli_error($_dbo->_conn);
                  $_cf->alert_display("danger", $emsg);
              }
          } else {
              $_cf->alert_display("warning", "A donor with this email already exists.");
          }
      }
      ?>

      <form action="" method="post" class="needs-validation" novalidate>
        <?php
        $token = md5(uniqid(rand(), true));
        $_SESSION['form_token'] = $token;
        ?>
        <input type="hidden" name="form_token" value="<?php echo $token; ?>">

        <div class="row g-3">
          <div class="col-12">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
              <label for="name"><i class="fas fa-user"></i> Full Name</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating mb-3">
              <select class="form-select" id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
              <label for="gender"><i class="fas fa-venus-mars"></i> Gender</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating mb-3">
              <input type="number" class="form-control" id="age" name="age" placeholder="Age" min="18" max="65" required>
              <label for="age"><i class="fas fa-birthday-cake"></i> Age</label>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-floating mb-3">
              <select class="form-select" id="blood_group" name="blood_group" required>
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
              <label for="blood_group"><i class="fas fa-tint"></i> Blood Group</label>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-floating mb-3">
              <input type="tel" class="form-control" id="contact" name="contact" placeholder="Contact Number" required>
              <label for="contact"><i class="fas fa-phone"></i> Contact Number</label>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
              <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
            </div>
          </div>

          <div class="col-12">
            <div class="form-floating mb-3">
              <textarea class="form-control" id="address" name="address" placeholder="Address" style="height: 100px" required></textarea>
              <label for="address"><i class="fas fa-map-marker-alt"></i> Address</label>
            </div>
          </div>

          <div class="col-12">
            <div class="form-floating mb-3">
              <input type="date" class="form-control" id="last_donation" name="last_donation" max="<?php echo date('Y-m-d'); ?>">
              <label for="last_donation"><i class="fas fa-calendar-alt"></i> Last Donation Date (Optional)</label>
            </div>
            <small class="text-muted">Leave blank if this is your first donation</small>
          </div>

          <div class="col-12">
            <div class="form-check mb-3">
              <input type="checkbox" class="form-check-input" id="agree_terms" required>
              <label class="form-check-label" for="agree_terms">
                I agree to the <a href="#" class="text-decoration-none">terms and conditions</a> and confirm I'm healthy
              </label>
            </div>
          </div>

          <div class="col-12 text-center">
            <button type="submit" name="form_data_submit" class="btn btn-register btn-lg text-white">
              <i class="fas fa-heart"></i> Register as Donor
            </button>
          </div>
        </div>
      </form>

      <div class="text-center mt-4">
        <div class="alert alert-success">
          <h6><i class="fas fa-info-circle"></i> Donor Requirements:</h6>
          <div class="row text-start">
            <div class="col-md-6">
              <ul class="list-unstyled mb-0">
                <li>• Age: 18-65 years</li>
                <li>• Weight: Minimum 50 kg</li>
                <li>• Good health condition</li>
              </ul>
            </div>
            <div class="col-md-6">
              <ul class="list-unstyled mb-0">
                <li>• No major illness history</li>
                <li>• 56 days gap between donations</li>
                <li>• Valid identification required</li>
              </ul>
            </div>
          </div>
        </div>
        
        <p class="text-muted">
          Already have an account? <a href="donor_login.php" class="text-decoration-none">Login here</a><br>
          Need blood? <a href="recipient_registration.php" class="text-decoration-none">Register as Recipient</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
  'use strict';
  window.addEventListener('load', function() {
    var forms = document.getElementsByClassName('needs-validation');
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>

</body>
</html>
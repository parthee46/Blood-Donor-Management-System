<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

<?php
$utype1="";
$uname1="";
if(isset($_SESSION['user_type']))
{
$utype1=$_SESSION['user_type'];
$uname1=$_SESSION['user_name'];
}

?>

      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
          <img src="images/user1.jpg" class="user-image img-circle elevation-2" alt="User Image">
          <span class="d-none d-md-inline"><?= $uname1 ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 0px;">
          <!-- User image -->
          <li class="user-header bg-primary">
            <img src="images/user1.jpg" class="img-circle elevation-2" alt="User Image">
            <p>
              <?= $uname1 ?>
              <small><?= $utype1 ?></small>
            </p>
          </li>
          <!-- Menu Body -->
          <li class="user-body">
            <div class="row">
              <div class="col-12 ">
                <?php
 /*
        if ($utype1 == 'admin') {
         
             ?><a href="admin_change_password.php">Change Password</a> <?php
      
             } */
    ?>
                
              </div>
            </div>
            <!-- /.row -->
          </li>
          <!-- Menu Footer-->
           
          <li class="user-footer">
            <a href="logout.php" class="btn btn-default btn-flat float-right">Log out</a>
          </li>
        </ul>
      </li>
      
    </ul>
  </nav>
<!-- /.navbar -->
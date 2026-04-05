<?php
session_start();
include "lib/autoload.php";
include "lib/admin_session_check.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include "inc/title.php"; ?>
  <?php include "inc/form_top_links.php"; ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <?php include "inc/header.php"; ?>
    <?php include "inc/sidemenu.php"; ?>
  

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-1">
          <div class="col-sm-6"></div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12 mx-auto">
         
            <!-- Horizontal Form -->
            <div class="card mycard">
              <!-------------------*Form title------------------->
              <div class="card-header">
                <h3 class="card-title">Admin | Add </h3>
              </div>
              <!-- /.card-header -->
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <!--------------*Link to view page from add page---------->
                        <a href="admin_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
            <div class="row"><div class="col-md-10 mx-auto">
<?php
  $_dbo=new dbOperation;
  $_cf=new commonFunction;
  $_lfd=new loadFormData;
/*------------------------------Form save script end------------------------*/

if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) 
{
 
    unset($_SESSION['form_token']); 

    /*------------*Form field------------------*/
    $username=$_dbo->clean_input($_POST["username"]);
    $password=$_dbo->clean_input($_POST["password"]);
    $email=$_dbo->clean_input($_POST["email"]);
    $full_name=$_dbo->clean_input($_POST["full_name"]);
    $status=$_dbo->clean_input($_POST["status"]);

    /*------------*unique table columns------*/ 
    $_where_count = array(  
    'username'     =>  $username
    );
    
    $_where_count_email = array(  
    'email'     =>  $email
    );

    /*------------*Hash password for security------*/
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    /*------------*SQL query to insert data------*/ 
    $sql = "INSERT INTO `admins` (username, password, email, full_name, status) VALUES ('$username', '$hashed_password', '$email', '$full_name', '$status')";
    
    /*-------------*count record for check duplicate----*/
    if($_dbo->count_record("admins",$_where_count)<1 && $_dbo->count_record("admins",$_where_count_email)<1)  
    {  
        // Execute the query
        if (mysqli_query($_dbo->_conn, $sql)) {
            $_cf->alert_display("success","New admin account created successfully");
        } else {
            $emsg="Error: " . mysqli_error($_dbo->_conn);
            $_cf->alert_display("danger",$emsg);
        }
    }
    else
    {
        $_cf->alert_display("warning","This username or email already exists.");
    }

}

/*------------------------------Form save script end------------------------*/
?>              
            
            </div></div></div>
            
            <div class="col-md-10 ">
            



<!-----------------------------------------form inner start -------------------------------------------->
              <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                    <?php
                        //for avoid duplicate record insert, when page refresh 
                        $token = md5(uniqid(rand(), true));
                        $_SESSION['form_token'] = $token;
                    ?>
                    <input type="hidden" name="form_token" value="<?php echo $token; ?>">

                <div class="card-body">
                  <!-----------------*Form field start-------------->

                  <div class="form-group row">
                    <label  class=" col-sm-5 col-form-label text-right">Username</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control"  name="username" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Password</label>
                    <div class="col-sm-7">
                      <input type="password" class="form-control" name="password" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Email</label>
                    <div class="col-sm-7">
                      <input type="email" class="form-control" name="email" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Full Name</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" name="full_name" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Status</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="status" required>
                        <option value="">Select Status</option>
                        <?php echo $_lfd->load($_lfd->admin_status()); ?>
                      </select>
                    </div>
                  </div>

                  <!-----------------Form field end-------------->
                </div>
                <!--------------Form data submission------->
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="form_data_submit" class="btn btn-primary">Save</button>&nbsp;&nbsp;&nbsp;
                      <button type="reset" class="btn btn-secondary ">Reset</button>
                    </div>
                </div>
                <!---------------------------------------->
              </form>
<!-----------------------------------------form inner end -------------------------------------------->
              </div>
              
              </div>
            </div>
            <!-- /.card -->

          </div>
          <!--/.col (left) -->
         
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

  <?php include "inc/footer.php"; ?>


</div>
<!-- ./wrapper -->
<?php include "inc/form_bottom_links.php"; ?>

</body>
</html>
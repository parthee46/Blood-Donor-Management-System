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
              
              <div class="card-header">
                <!-------------------*Form title------------------->
                <h3 class="card-title">Admin | Edit </h3>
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
/*------------------------------Form update script end------------------------*/

if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) 
{
    unset($_SESSION['form_token']); 

    /*------------*Form field------------------*/
    $username=$_dbo->clean_input($_POST["username"]);
    $email=$_dbo->clean_input($_POST["email"]);
    $full_name=$_dbo->clean_input($_POST["full_name"]);
    $status=$_dbo->clean_input($_POST["status"]);

    $utime=date('Y-m-d H:i:s');
    
    $record_id=$_dbo->clean_input($_POST["record_id"]);

    /*------------*unique table columns------*/ 
    $_where_count = array(  
    'username'     =>  $username
    );
    
    $_where_count_email = array(  
    'email'     =>  $email
    );

    /*-------------*count record for check duplicate----*/
    $record_count=$_dbo->count_record_update("admins",$_where_count,$record_id);
    $record_count_email=$_dbo->count_record_update("admins",$_where_count_email,$record_id);

    if($record_count<1 && $record_count_email<1)
    {
        /*------------*SQL query to update record------*/ 
        $sql_u="UPDATE admins SET username='$username', email='$email', full_name='$full_name', status='$status', updated_at='$utime' WHERE id=$record_id";

        if (mysqli_query($_dbo->_conn, $sql_u)) {
            $_cf->alert_display("success","Admin record updated successfully");
        } else {
            $emsg= "Error: " . $sql_u . "<br>" . mysqli_error($_dbo->_conn);
            $_cf->alert_display("error",$emsg);
        }

    }
    else
    {
        $_cf->alert_display("warning","This username or email already exists.");
    }

}

/*------------------------------Form update script end------------------------*/
?> 

<?php
// Handle password update
if (isset($_POST["password_update_submit"]) && $_POST['password_token'] == $_SESSION['password_token']) 
{
    unset($_SESSION['password_token']); 

    $new_password=$_dbo->clean_input($_POST["new_password"]);
    $confirm_password=$_dbo->clean_input($_POST["confirm_password"]);
    $record_id=$_dbo->clean_input($_POST["record_id"]);
    
    if($new_password === $confirm_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $utime=date('Y-m-d H:i:s');
        
        $sql_u="UPDATE admins SET password='$hashed_password', updated_at='$utime' WHERE id=$record_id";
        
        if (mysqli_query($_dbo->_conn, $sql_u)) {
            $_cf->alert_display("success","Password updated successfully");
        } else {
            $_cf->alert_display("error","Error updating password");
        }
    } else {
        $_cf->alert_display("warning","Passwords do not match");
    }
}
?>             
<?php

/*------------------------------- get db record start (based on id) --------------------*/
if(isset($_GET["id"]))
{
    $id=$_GET['id'];
    $id=intval($id);

    $_where_count = array(  
        'id'     =>  $id
    );

    /*-----------------*Count record based on id-------*/
    if($_dbo->count_record("admins",$_where_count))
    {
        /*------------*SQL query to update record------*/
        $sql_s="SELECT * FROM admins WHERE id=$id limit 1";
        $result=mysqli_query($_dbo->_conn,$sql_s);
        $row = $result->fetch_assoc();
    }
    else
    {
        $_cf->alert("Error in fetch record");
        /*-----------*Redirect to view page------*/
        $_cf->redirect("admin_view.php");  
    }

}
/*------------------------------- get db record end --------------------*/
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
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                <div class="card-body">
                  <!-----------------*Form field start-------------->

                  <div class="form-group row">
                    <label  class=" col-sm-5 col-form-label text-right">Username</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control"  name="username" value="<?php echo $row['username']; ?>" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Email</label>
                    <div class="col-sm-7">
                      <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Full Name</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" name="full_name" value="<?php echo $row['full_name']; ?>" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Status</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="status" required>
                        <option value="">Select Status</option>
                        <?php echo $_lfd->load($_lfd->admin_status(), $row['status']); ?>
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
         

        <!--------------------password update section start------------->
           <div class="col-md-12 mx-auto">
         
            <!-- Horizontal Form -->
            <div class="card mycard">
              
              <div class="card-header">
                <!-------------------*Form title------------------->
                <h3 class="card-title">Admin | Change Password </h3>
              </div>
              <!-- /.card-header -->
            <div class="row">
            
            <div class="col-md-12 ">
            <div class="row"><div class="col-md-10 mx-auto">
           
            </div></div></div>
            
            <div class="col-md-10 ">
            



<!-----------------------------------------form inner start -------------------------------------------->
              <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                    <?php
                        //for avoid duplicate record insert, when page refresh 
                        $token = md5(uniqid(rand(), true));
                        $_SESSION['password_token'] = $token;
                    ?>
                    <input type="hidden" name="password_token" value="<?php echo $token; ?>">
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                <div class="card-body">
                  <!-----------------*Form field start-------------->

                  <div class="form-group row">
                    <label  class=" col-sm-5 col-form-label text-right">New Password</label>
                    <div class="col-sm-7">
                      <input type="password" class="form-control"  name="new_password" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class=" col-sm-5 col-form-label text-right">Confirm Password</label>
                    <div class="col-sm-7">
                      <input type="password" class="form-control"  name="confirm_password" required>
                    </div>
                  </div>

                  <!-----------------Form field end-------------->
                </div>
                <!--------------Form data submission------->
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="password_update_submit" class="btn btn-warning">Change Password</button>&nbsp;&nbsp;&nbsp;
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

<!--------------------password update section end------------->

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
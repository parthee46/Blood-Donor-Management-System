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
  
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-1">
          <div class="col-sm-6"></div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 mx-auto">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Donor | Edit </h3>
              </div>
              
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <a href="donor_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
            <div class="row"><div class="col-md-10 mx-auto">
<?php
    $_dbo=new dbOperation;
    $_cf=new commonFunction;
    $_lfd=new loadFormData;

if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) 
{
    unset($_SESSION['form_token']); 

    $name=$_dbo->clean_input($_POST["name"]);
    $gender=$_dbo->clean_input($_POST["gender"]);
    $age=$_dbo->clean_input($_POST["age"]);
    $blood_group=$_dbo->clean_input($_POST["blood_group"]);
    $contact=$_dbo->clean_input($_POST["contact"]);
    $email=$_dbo->clean_input($_POST["email"]);
    $address=$_dbo->clean_input($_POST["address"]);
    $last_donation=$_dbo->clean_input($_POST["last_donation"]);
    $status=$_dbo->clean_input($_POST["status"]);

    $utime=date('Y-m-d H:i:s');
    $record_id=$_dbo->clean_input($_POST["record_id"]);

    $_where_count = array(  
        'email' => $email
    );

    $record_count=$_dbo->count_record_update("donors",$_where_count,$record_id);

    if($record_count<1)
    {
        $sql_u="UPDATE donors SET name='$name', gender='$gender', age=$age, blood_group='$blood_group', contact='$contact', email='$email', address='$address', last_donation='$last_donation', status='$status', updated_at='$utime' WHERE id=$record_id";

        if (mysqli_query($_dbo->_conn, $sql_u)) {
            $_cf->alert_display("success","Donor record updated successfully");
        } else {
            $emsg= "Error: " . $sql_u . "<br>" . mysqli_error($_dbo->_conn);
            $_cf->alert_display("error",$emsg);
        }
    }
    else
    {
        $_cf->alert_display("warning","A donor with this email already exists.");
    }
}

if(isset($_GET["id"]))
{
    $id=$_GET['id'];
    $id=intval($id);

    $_where_count = array(  
        'id' => $id
    );

    if($_dbo->count_record("donors",$_where_count))
    {
        $sql_s="SELECT * FROM donors WHERE id=$id limit 1";
        $result=mysqli_query($_dbo->_conn,$sql_s);
        $row = $result->fetch_assoc();
    }
    else
    {
        $_cf->alert("Error in fetch record");
        $_cf->redirect("donor_view.php");  
    }
}
?>
            
            </div></div></div>
            
            <div class="col-md-10 ">
              <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                    <?php
                        $token = md5(uniqid(rand(), true));
                        $_SESSION['form_token'] = $token;
                    ?>
                    <input type="hidden" name="form_token" value="<?php echo $token; ?>">
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                <div class="card-body">

                  <div class="form-group row">
                    <label  class=" col-sm-5 col-form-label text-right">Name</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control"  name="name" value="<?php echo $row['name']; ?>" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Gender</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="gender" required>
                        <option value="">Select Gender</option>
                        <?php echo $_lfd->load($_lfd->gender(), $row['gender']); ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Age</label>
                    <div class="col-sm-7">
                      <input type="number" class="form-control" name="age" value="<?php echo $row['age']; ?>" min="18" max="65" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Blood Group</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="blood_group" required>
                        <option value="">Select Blood Group</option>
                        <?php echo $_lfd->load($_lfd->blood_groups(), $row['blood_group']); ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Contact</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" name="contact" value="<?php echo $row['contact']; ?>" pattern="[0-9]{10}" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Email</label>
                    <div class="col-sm-7">
                      <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Address</label>
                    <div class="col-sm-7">
                      <textarea class="form-control" name="address" rows="3" required><?php echo $row['address']; ?></textarea>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Last Donation Date</label>
                    <div class="col-sm-7">
                      <input type="date" class="form-control" name="last_donation" value="<?php echo $row['last_donation']; ?>">
                      <small class="text-muted">Leave empty if never donated before</small>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Status</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="status" required>
                        <?php echo $_lfd->load($_lfd->donor_status(), $row['status']); ?>
                      </select>
                    </div>
                  </div>
                </div>
                
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="form_data_submit" class="btn btn-primary">Update</button>&nbsp;&nbsp;&nbsp;
                      <button type="reset" class="btn btn-secondary ">Reset</button>
                    </div>
                </div>
              </form>
              </div>
              
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include "inc/footer.php"; ?>

</div>
<?php include "inc/form_bottom_links.php"; ?>

</body>
</html>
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
                <h3 class="card-title">Blood Inventory | Add </h3>
              </div>
              <!-- /.card-header -->
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <!--------------*Link to view page from add page---------->
                        <a href="blood_inventory_view.php" class="btn  btn-primary btn-sm radius-4">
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
    $blood_group=$_dbo->clean_input($_POST["blood_group"]);
    $quantity=$_dbo->clean_input($_POST["quantity"]);

    /*------------*unique table columns------*/ 
    $_where_count = array(  
    'blood_group'     =>  $blood_group
    );

    
    /*------------*SQL query to insert data------*/ 
    $sql = "INSERT INTO `blood_inventory` (blood_group, quantity) VALUES ('$blood_group', $quantity)";
    
    /*-------------*count record for check duplicate----*/
    if($_dbo->count_record("blood_inventory",$_where_count)<1)  
    {  
        // Execute the query
        if (mysqli_query($_dbo->_conn, $sql)) {
            $_cf->alert_display("success","New blood inventory record created successfully");
        } else {
            $emsg="Error: " . mysqli_error($_dbo->_conn);
            $_cf->alert_display("danger",$emsg);
        }
    }
    else
    {
        $_cf->alert_display("warning","This blood group inventory already exists. Use edit to update quantity.");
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
                    <label  class=" col-sm-5 col-form-label text-right">Blood Group</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="blood_group" required>
                        <option value="">Select Blood Group</option>
                        <?php echo $_lfd->load($_lfd->blood_groups()); ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Quantity (Units)</label>
                    <div class="col-sm-7">
                      <input type="number" class="form-control" name="quantity" min="0" max="100" required>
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
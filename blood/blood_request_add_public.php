<?php
session_start();
include "lib/autoload.php";
// Check donor session for the request form
if (!isset($_SESSION['donor_id']) && !isset($_SESSION['recipient_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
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

    <?php 
    // Include appropriate header based on user type
    if(isset($_SESSION['user_id'])) {
        include "inc/header.php";
        include "inc/sidemenu.php";
    }
    ?>
  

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
                <h3 class="card-title">Blood Request | Add </h3>
              </div>
              <!-- /.card-header -->
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="blood_request_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                        <?php elseif(isset($_SESSION['recipient_id'])): ?>
                        <a href="recipient_dashboard.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back to Dashboard
                        </a>
                        <?php endif; ?>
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
    $recipient_id=$_dbo->clean_input($_POST["recipient_id"]);
    $blood_group=$_dbo->clean_input($_POST["blood_group"]);
    $quantity=$_dbo->clean_input($_POST["quantity"]);
    $remarks=$_dbo->clean_input($_POST["remarks"]);
    $status = 'Pending'; // Default status

    /*------------*SQL query to insert data------*/ 
    $sql = "INSERT INTO `blood_requests` (recipient_id, blood_group, quantity, status, remarks) VALUES ($recipient_id, '$blood_group', $quantity, '$status', '$remarks')";
    
    // Execute the query
    if (mysqli_query($_dbo->_conn, $sql)) {
        $_cf->alert_display("success","Blood request submitted successfully. You will be contacted soon.");
        
        // Update blood inventory if admin is making the request
        if(isset($_SESSION['user_id'])) {
            // Check if we have enough stock
            $inventory_check = "SELECT quantity FROM blood_inventory WHERE blood_group='$blood_group'";
            $inventory_result = mysqli_query($_dbo->_conn, $inventory_check);
            
            if($inventory_result && $inventory_result->num_rows > 0) {
                $inventory = $inventory_result->fetch_assoc();
                if($inventory['quantity'] >= $quantity) {
                    // Auto-approve if sufficient stock
                    $request_id = mysqli_insert_id($_dbo->_conn);
                    $approve_sql = "UPDATE blood_requests SET status='Approved', approved_by={$_SESSION['user_id']}, approved_date=NOW() WHERE id=$request_id";
                    mysqli_query($_dbo->_conn, $approve_sql);
                    
                    // Reduce inventory
                    $update_inventory = "UPDATE blood_inventory SET quantity=quantity-$quantity WHERE blood_group='$blood_group'";
                    mysqli_query($_dbo->_conn, $update_inventory);
                    
                    $_cf->alert_display("info","Request auto-approved due to sufficient stock. Inventory updated.");
                }
            }
        }
    } else {
        $emsg="Error: " . mysqli_error($_dbo->_conn);
        $_cf->alert_display("danger",$emsg);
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
                    <label  class=" col-sm-5 col-form-label text-right">Recipient</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="recipient_id" required>
                        <option value="">Select Recipient</option>
                        <?php 
                        // If recipient is logged in, pre-select them
                        if(isset($_SESSION['recipient_id'])) {
                            $recipient_id = $_SESSION['recipient_id'];
                            $recipient_sql = "SELECT id, name FROM recipients WHERE id=$recipient_id";
                        } else {
                            $recipient_sql = "SELECT id, name FROM recipients WHERE status='Active' ORDER BY name";
                        }
                        $recipient_result = mysqli_query($_dbo->_conn, $recipient_sql);
                        while($recipient = $recipient_result->fetch_assoc()) {
                            $selected = (isset($_SESSION['recipient_id']) && $_SESSION['recipient_id'] == $recipient['id']) ? 'selected' : '';
                            echo "<option value='{$recipient['id']}' $selected>{$recipient['name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Blood Group</label>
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
                      <select class="form-control" name="quantity" required>
                        <option value="">Select Quantity</option>
                        <?php echo $_lfd->load($_lfd->quantity_range()); ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Remarks</label>
                    <div class="col-sm-7">
                      <textarea class="form-control" name="remarks" rows="3" placeholder="Optional: Urgency level, medical reason, etc."></textarea>
                    </div>
                  </div>

                  <!-----------------Form field end-------------->
                </div>
                <!--------------Form data submission------->
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="form_data_submit" class="btn btn-primary">Submit Request</button>&nbsp;&nbsp;&nbsp;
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

  <?php 
  if(isset($_SESSION['user_id'])) {
      include "inc/footer.php";
  }
  ?>


</div>
<!-- ./wrapper -->
<?php include "inc/form_bottom_links.php"; ?>

</body>
</html>
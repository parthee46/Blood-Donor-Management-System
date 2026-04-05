<?php
session_start();
include "lib/autoload.php";
//include "lib/admin_session_check.php";   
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
          <div class="col-sm-6">
            <h1>New Blood Request</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 mx-auto">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Blood Request | Add </h3>
              </div>
              
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <a href="blood_request_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
            <div class="row"><div class="col-md-10 mx-auto">
<?php

    $_dbo=new dbOperation; 
    $_cf=new commonFunction; 
    $_lfd=new loadFormData;
    $_ltd=new loadTableData;

if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) 
{
    unset($_SESSION['form_token']); 

    $recipient_id=$_dbo->clean_input($_POST["recipient_id"]);
    $blood_group=$_dbo->clean_input($_POST["blood_group"]);
    $quantity=$_dbo->clean_input($_POST["quantity"]);
    $remarks=$_dbo->clean_input($_POST["remarks"]);
    $status = 'Pending'; // Default status
    
    // Check if blood is available
    $available_units = $_ltd->get_blood_inventory_quantity($_dbo->_conn, $blood_group);
    
    if($available_units >= $quantity) {
        $sql = "INSERT INTO `blood_requests` (recipient_id, blood_group, quantity, status, remarks) VALUES ($recipient_id, '$blood_group', $quantity, '$status', '$remarks')";
        
        if (mysqli_query($_dbo->_conn, $sql)) {
            $_cf->alert_display("success","Blood request submitted successfully");
        } else {
            $emsg="Error: " . mysqli_error($_dbo->_conn);
            $_cf->alert_display("danger",$emsg);
        }
    } else {
        $_cf->alert_display("warning","Insufficient blood stock. Available: $available_units units, Requested: $quantity units");
    }
}

?>              
            
            </div></div></div>
            
            <div class="col-md-10 ">
              <form action="" method="post" enctype="multipart/form-data" class="form-horizontal" name="blood_request_add">
                    <?php
                        $token = md5(uniqid(rand(), true));
                        $_SESSION['form_token'] = $token;
                    ?>
                    <input type="hidden" name="form_token" value="<?php echo $token; ?>">

                <div class="card-body">
                  <div class="form-group row">
                    <label  class=" col-sm-5  col-form-label text-right">Recipient</label>
                    <div class="col-sm-7 ">
                      <select class="form-control" name="recipient_id" required>
                        <option value="">Select Recipient</option>
                        <?php
                        $recipient_results = $_ltd->list_recipients_content();
                        while($rec_row = $recipient_results->fetch_assoc()) {
                            echo '<option value="'.$rec_row['id'].'">'.$rec_row['name'].' ('.$rec_row['blood_group'].' - '.$rec_row['contact'].')</option>';
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Blood Group Required</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="blood_group" id="blood_group" required>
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
                      <textarea class="form-control" name="remarks" rows="3" placeholder="Enter any special requirements or medical condition details"></textarea>
                    </div>
                  </div>
                  
                  <!-- Blood Availability Display -->
                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Available Stock</label>
                    <div class="col-sm-7">
                      <div id="stock_info" class="alert alert-info" style="display: none;">
                        <strong>Available Units: </strong><span id="available_units">-</span>
                      </div>
                    </div>
                  </div>
                </div>
                
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="form_data_submit" class="btn btn-primary">Submit Request</button>&nbsp;&nbsp;&nbsp;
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

<script>
$(document).ready(function() {
    $('#blood_group').change(function() {
        var blood_group = $(this).val();
        if(blood_group) {
            // You can add AJAX call here to get real-time stock
            // For now, we'll show the stock info section
            $('#stock_info').show();
            // This would normally be populated via AJAX
            $('#available_units').text('Loading...');
        } else {
            $('#stock_info').hide();
        }
    });
});
</script>

</body>
</html>
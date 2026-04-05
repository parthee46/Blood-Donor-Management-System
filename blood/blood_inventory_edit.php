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
          <div class="col-sm-6">
            <h1>Update Blood Inventory</h1>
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
                <h3 class="card-title">Blood Inventory | Update Stock </h3>
              </div>
              
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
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
    $_ltd=new loadTableData;

if (isset($_POST["form_data_submit"]) && $_POST['form_token'] == $_SESSION['form_token']) 
{
    unset($_SESSION['form_token']); 

    $blood_group=$_dbo->clean_input($_POST["blood_group"]);
    $quantity=$_dbo->clean_input($_POST["quantity"]);
    $action_type=$_dbo->clean_input($_POST["action_type"]);

    $utime=date('Y-m-d H:i:s');
    $record_id=$_dbo->clean_input($_POST["record_id"]);

    // Calculate new quantity based on action type
    if($action_type == 'add') {
        $sql_u="UPDATE blood_inventory SET quantity = quantity + $quantity, last_updated='$utime' WHERE id=$record_id";
        $message = "Blood units added successfully";
    } else {
        // Check if we have enough stock
        $current_stock = $_ltd->get_blood_inventory_quantity($_dbo->_conn, $blood_group);
        if($current_stock >= $quantity) {
            $sql_u="UPDATE blood_inventory SET quantity = quantity - $quantity, last_updated='$utime' WHERE id=$record_id";
            $message = "Blood units removed successfully";
        } else {
            $_cf->alert_display("warning","Insufficient stock. Available: $current_stock units");
            $sql_u = null;
        }
    }

    if($sql_u && mysqli_query($_dbo->_conn, $sql_u)) {
        $_cf->alert_display("success",$message);
    } else if($sql_u) {
        $emsg= "Error: " . mysqli_error($_dbo->_conn);
        $_cf->alert_display("error",$emsg);
    }
}

if(isset($_GET["id"]))
{
    $id=$_GET['id'];
    $id=intval($id);

    $_where_count = array(  
        'id' => $id
    );

    if($_dbo->count_record("blood_inventory",$_where_count))
    {
        $sql_s="SELECT * FROM blood_inventory WHERE id=$id limit 1";
        $result=mysqli_query($_dbo->_conn,$sql_s);
        $row = $result->fetch_assoc();
    }
    else
    {
        $_cf->alert("Error in fetch record");
        $_cf->redirect("blood_inventory_view.php");  
    }
}
else
{
    // If no ID, show all blood groups for selection
    $show_selection = true;
}
?>
            
            </div></div></div>
            
            <?php if(isset($show_selection)): ?>
            <!-- Blood Group Selection -->
            <div class="col-md-10">
                <div class="card-body">
                    <h5>Select Blood Group to Update:</h5>
                    <div class="row">
                        <?php
                        $inventory_results = $_ltd->list_blood_inventory_content();
                        while($inv_row = $inventory_results->fetch_assoc()) {
                            $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($inv_row['blood_group']));
                            $status_class = $inv_row['quantity'] > 5 ? 'border-success' : ($inv_row['quantity'] > 2 ? 'border-warning' : 'border-danger');
                        ?>
                        <div class="col-md-3 mb-3">
                            <div class="card <?php echo $status_class; ?>">
                                <div class="card-body text-center">
                                    <span class="badge blood-group-badge bg-<?php echo $blood_class; ?> mb-2"><?php echo $inv_row['blood_group']; ?></span>
                                    <p class="mb-2"><?php echo $inv_row['quantity']; ?> Units</p>
                                    <a href="blood_inventory_edit.php?id=<?php echo $inv_row['id']; ?>" class="btn btn-primary btn-sm">Update</a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            
            <div class="col-md-10 ">
              <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                    <?php
                        $token = md5(uniqid(rand(), true));
                        $_SESSION['form_token'] = $token;
                    ?>
                    <input type="hidden" name="form_token" value="<?php echo $token; ?>">
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="blood_group" value="<?php echo $row['blood_group']; ?>">
                    
                <div class="card-body">
                  
                  <!-- Current Stock Display -->
                  <div class="alert alert-info">
                    <h5>Current Stock Information</h5>
                    <p><strong>Blood Group:</strong> 
                      <?php 
                      $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                      ?>
                      <span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span>
                    </p>
                    <p><strong>Current Units:</strong> <?php echo $row['quantity']; ?> Units</p>
                    <p><strong>Last Updated:</strong> <?php echo $_cf->date_time_format1($row['last_updated']); ?></p>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Action Type</label>
                    <div class="col-sm-7">
                      <select class="form-control" name="action_type" required>
                        <option value="">Select Action</option>
                        <option value="add">Add Blood Units</option>
                        <option value="remove">Remove Blood Units</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label  class="col-sm-5 col-form-label text-right">Quantity</label>
                    <div class="col-sm-7">
                      <input type="number" class="form-control" name="quantity" min="1" required>
                      <small class="text-muted">Number of units to add or remove</small>
                    </div>
                  </div>
                  
                </div>
                
                 <div class="form-group row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" name="form_data_submit" class="btn btn-primary">Update Stock</button>&nbsp;&nbsp;&nbsp;
                      <button type="reset" class="btn btn-secondary ">Reset</button>
                    </div>
                </div>
              </form>
              </div>
              
              <?php endif; ?>
              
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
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
            <h1>Blood Request Details</h1>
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
                <h3 class="card-title">Blood Request | Show </h3>
              </div>
              
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <a href="blood_request_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
<?php
 $_dbo=new dbOperation;
$_cf=new commonFunction;
$_ltd=new loadTableData;

if(isset($_GET["id"]))
{
    $id=$_GET['id'];
    $id=intval($id);

    $_where_count = array(  
        'id' => $id
    );

    if($_dbo->count_record("blood_requests",$_where_count))
    {
        $sql_s="SELECT br.*, r.name as recipient_name, r.contact as recipient_contact, r.email as recipient_email, r.address as recipient_address FROM blood_requests br JOIN recipients r ON br.recipient_id = r.id WHERE br.id=$id limit 1";
        $result=mysqli_query($_dbo->_conn,$sql_s);
        $row = $result->fetch_assoc();
    }
    else
    {
        $_cf->alert("Error in fetch record");
        $_cf->redirect("blood_request_view.php");  
    }
}
?>
              <form class="form-horizontal">
                <div class="card-body" >
                  <div style="border: 1px solid #dee2e6;padding-right:8px;padding-left:7px;">
                  
                  <h5 class="mb-3">Request Information</h5>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Request ID</label>
                    <label  class=" col-sm-7 col-form-label text-la">#BR<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Blood Group Required</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                      ?>
                      <span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span>
                    </label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Quantity Required</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['quantity']; ?> Units</label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Request Status</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      $status_class = $row['status'] == 'Approved' ? 'status-approved' : ($row['status'] == 'Pending' ? 'status-pending' : 'status-rejected');
                      ?>
                      <span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                    </label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Remarks</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['remarks'] ? $row['remarks'] : 'No remarks'; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Request Date</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php echo $_cf->date_time_format1($row['request_date']); ?>
                    </label>
                  </div>
                  
                  <?php if($row['approved_date']): ?>
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Approved/Rejected Date</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php echo $_cf->date_time_format1($row['approved_date']); ?>
                    </label>
                  </div>
                  <?php endif; ?>
                  
                  <hr>
                  <h5 class="mb-3">Recipient Information</h5>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Recipient Name</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['recipient_name']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Contact</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['recipient_contact']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Email</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['recipient_email']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Address</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['recipient_address']; ?></label>
                  </div>
                  
                  <?php
                  // Show available stock for the requested blood group
                  $available_stock = $_ltd->get_blood_inventory_quantity($_dbo->_conn, $row['blood_group']);
                  ?>
                  
                  <hr>
                  <h5 class="mb-3">Stock Information</h5>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Available Stock</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <span class="badge badge-info"><?php echo $available_stock; ?> Units</span>
                      <?php if($available_stock >= $row['quantity']): ?>
                        <span class="text-success ml-2">✓ Sufficient stock available</span>
                      <?php else: ?>
                        <span class="text-danger ml-2">⚠ Insufficient stock</span>
                      <?php endif; ?>
                    </label>
                  </div>

                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Record Updated At</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php echo $_cf->date_time_format1($row['updated_at']); ?>
                    </label>
                  </div>
                  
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
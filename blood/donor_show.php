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
                <h3 class="card-title">Donor | Show </h3>
              </div>
              
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <a href="donor_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
<?php
 $_dbo=new dbOperation;
$_cf=new commonFunction;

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
              <form class="form-horizontal">
                <div class="card-body" >
                  <div style="border: 1px solid #dee2e6;padding-right:8px;padding-left:7px;">
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Name</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['name']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Gender</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['gender']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Age</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['age']; ?> years</label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Blood Group</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                      ?>
                      <span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span>
                    </label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Contact</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['contact']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Email</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['email']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Address</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['address']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Last Donation Date</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      if($row['last_donation']) {
                          echo $_cf->date_format1($row['last_donation']);
                          echo " (" . $_cf->days_since_last_donation($row['last_donation']) . ")";
                      } else {
                          echo "Never donated";
                      }
                      ?>
                    </label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Donation Eligibility</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      if($_cf->can_donate($row['last_donation'])) {
                          echo '<span class="text-success">Eligible to donate</span>';
                      } else {
                          echo '<span class="text-danger">Not eligible (must wait 56 days between donations)</span>';
                      }
                      ?>
                    </label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Status</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php 
                      $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                      ?>
                      <span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                    </label>
                  </div>

                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Registered Date</label>
                    <label  class=" col-sm-7 col-form-label text-la">
                      <?php echo $_cf->date_time_format1($row['date_registered']); ?>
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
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
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Blood Availability</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        
        <?php
        $_dbo=new dbOperation;
        $_cf=new commonFunction;
        $_ltd=new loadTableData;
        $_lfd=new loadFormData;
        
        // Get blood inventory
        $inventory_results = $_ltd->list_blood_inventory_content();
        ?>
        
        <!-- Blood Group Cards -->
        <div class="row">
          <?php
          while($row = $inventory_results->fetch_assoc()) {
              $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
              $status_class = $row['quantity'] > 5 ? 'border-success' : ($row['quantity'] > 2 ? 'border-warning' : 'border-danger');
              $status_color = $row['quantity'] > 5 ? 'success' : ($row['quantity'] > 2 ? 'warning' : 'danger');
              $status_text = $row['quantity'] > 5 ? 'Good Stock' : ($row['quantity'] > 2 ? 'Low Stock' : 'Critical');
              
              // Count eligible donors for this blood group
              $donor_count_sql = "SELECT COUNT(*) as total FROM donors WHERE blood_group='{$row['blood_group']}' AND status='Active'";
              $donor_result = mysqli_query($_dbo->_conn, $donor_count_sql);
              $donor_count = $donor_result->fetch_assoc()['total'];
          ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card <?php echo $status_class; ?> dashboard-card">
              <div class="card-body text-center">
                <div class="mb-3">
                  <span class="badge blood-group-badge bg-<?php echo $blood_class; ?> p-3" style="font-size: 18px;"><?php echo $row['blood_group']; ?></span>
                </div>
                
                <h4 class="card-title"><?php echo $row['quantity']; ?> Units</h4>
                <p class="card-text">
                  <span class="badge badge-<?php echo $status_color; ?>"><?php echo $status_text; ?></span>
                </p>
                
                <hr>
                
                <div class="row text-center">
                  <div class="col-6">
                    <strong><?php echo $donor_count; ?></strong><br>
                    <small>Donors</small>
                  </div>
                  <div class="col-6">
                    <strong><?php echo $_cf->date_format1($row['last_updated']); ?></strong><br>
                    <small>Last Updated</small>
                  </div>
                </div>
                
                <div class="mt-3">
                  <a href="donor_search.php?blood_group=<?php echo $row['blood_group']; ?>" class="btn btn-primary btn-sm">Find Donors</a>
                  <a href="blood_inventory_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Update Stock</a>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
        
        <!-- Blood Compatibility Chart -->
        <div class="row">
          <div class="col-md-12">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Blood Compatibility Chart</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <h5>Who can donate to whom?</h5>
                    <table class="table table-bordered table-sm">
                      <thead>
                        <tr>
                          <th>Donor Blood Group</th>
                          <th>Can Donate To</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        foreach($_lfd->blood_groups() as $donor_bg => $label) {
                            $can_donate_to = [];
                            foreach($_lfd->blood_groups() as $recipient_bg => $label2) {
                                if($_cf->blood_compatibility_check($donor_bg, $recipient_bg)) {
                                    $can_donate_to[] = $recipient_bg;
                                }
                            }
                        ?>
                        <tr>
                          <td>
                            <?php 
                            $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($donor_bg));
                            ?>
                            <span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $donor_bg; ?></span>
                          </td>
                          <td><?php echo implode(', ', $can_donate_to); ?></td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  
                  <div class="col-md-6">
                    <h5>Emergency Contact Information</h5>
                    <div class="alert alert-info">
                      <h6>In case of emergency blood requirement:</h6>
                      <ul class="mb-0">
                        <li><strong>Emergency Hotline:</strong> +91-1234-567890</li>
                        <li><strong>Blood Bank:</strong> +91-0987-654321</li>
                        <li><strong>Email:</strong> emergency@bloodbank.com</li>
                      </ul>
                    </div>
                    
                    <h6>Universal Donors & Recipients:</h6>
                    <div class="row text-center">
                      <div class="col-6">
                        <div class="card border-success">
                          <div class="card-body">
                            <span class="badge blood-group-badge bg-o_negative">O-</span>
                            <p class="mt-2 mb-0"><strong>Universal Donor</strong></p>
                            <small>Can donate to all blood groups</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="card border-info">
                          <div class="card-body">
                            <span class="badge blood-group-badge bg-ab_positive">AB+</span>
                            <p class="mt-2 mb-0"><strong>Universal Recipient</strong></p>
                            <small>Can receive from all blood groups</small>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="row">
          <div class="col-md-12">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Quick Statistics</h3>
              </div>
              <div class="card-body">
                <?php
                $total_stock = $_ltd->get_total_blood_units($_dbo->_conn);
                $total_donors = $_ltd->get_total_donors($_dbo->_conn);
                $pending_requests = $_ltd->get_pending_requests($_dbo->_conn);
                ?>
                <div class="row text-center">
                  <div class="col-md-3">
                    <div class="info-box bg-info">
                      <span class="info-box-icon"><i class="fas fa-tint"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Total Blood Units</span>
                        <span class="info-box-number"><?php echo $total_stock; ?></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="info-box bg-success">
                      <span class="info-box-icon"><i class="fas fa-user-friends"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Active Donors</span>
                        <span class="info-box-number"><?php echo $total_donors; ?></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="info-box bg-warning">
                      <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Pending Requests</span>
                        <span class="info-box-number"><?php echo $pending_requests; ?></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="info-box bg-danger">
                      <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                      <div class="info-box-content">
                        <span class="info-box-text">Critical Stock</span>
                        <?php
                        $critical_count_sql = "SELECT COUNT(*) as total FROM blood_inventory WHERE quantity <= 2";
                        $critical_result = mysqli_query($_dbo->_conn, $critical_count_sql);
                        $critical_count = $critical_result->fetch_assoc()['total'];
                        ?>
                        <span class="info-box-number"><?php echo $critical_count; ?></span>
                      </div>
                    </div>
                  </div>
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
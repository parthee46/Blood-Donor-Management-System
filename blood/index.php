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
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <?php
        $_dbo = new dbOperation;
        $_cf = new commonFunction;
        $_ltd = new loadTableData;
        
        // Get dashboard statistics
        $total_donors = $_ltd->get_total_donors($_dbo->_conn);
        $total_recipients = $_ltd->get_total_recipients($_dbo->_conn);
        $total_blood_units = $_ltd->get_total_blood_units($_dbo->_conn);
        $pending_requests = $_ltd->get_pending_requests($_dbo->_conn);
        ?>
        
        <!-- Summary Cards -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info donor-card dashboard-card">
              <div class="inner">
                <h3><?php echo $total_donors; ?></h3>
                <p>Total Donors</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-friends"></i>
              </div>
              <a href="donor_view.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success recipient-card dashboard-card">
              <div class="inner">
                <h3><?php echo $total_recipients; ?></h3>
                <p>Total Recipients</p>
              </div>
              <div class="icon">
                <i class="fas fa-heart"></i>
              </div>
              <a href="recipient_view.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning inventory-card dashboard-card">
              <div class="inner">
                <h3><?php echo $total_blood_units; ?></h3>
                <p>Blood Units Available</p>
              </div>
              <div class="icon">
                <i class="fas fa-tint"></i>
              </div>
              <a href="blood_inventory_view.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger request-card dashboard-card">
              <div class="inner">
                <h3><?php echo $pending_requests; ?></h3>
                <p>Pending Requests</p>
              </div>
              <div class="icon">
                <i class="fas fa-clipboard-list"></i>
              </div>
              <a href="blood_request_view.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>
        
        <!-- Blood Inventory Status -->
        <div class="row">
          <div class="col-md-6">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Blood Inventory Status</h3>
              </div>
              <div class="card-body">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>Blood Group</th>
                      <th>Units Available</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $inventory_results = $_ltd->list_blood_inventory_content();
                    while($row = $inventory_results->fetch_assoc()) {
                        $status_class = $row['quantity'] > 5 ? 'text-success' : ($row['quantity'] > 2 ? 'text-warning' : 'text-danger');
                        $status_text = $row['quantity'] > 5 ? 'Good' : ($row['quantity'] > 2 ? 'Low' : 'Critical');
                        
                        $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                    ?>
                    <tr>
                      <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                      <td><?php echo $row['quantity']; ?></td>
                      <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Recent Blood Requests</h3>
              </div>
              <div class="card-body">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>Recipient</th>
                      <th>Blood Group</th>
                      <th>Quantity</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $requests_sql = "SELECT br.*, r.name as recipient_name FROM blood_requests br JOIN recipients r ON br.recipient_id = r.id ORDER BY br.id DESC LIMIT 5";
                    $requests_results = mysqli_query($_dbo->_conn, $requests_sql);
                    while($row = $requests_results->fetch_assoc()) {
                        $status_class = $row['status'] == 'Approved' ? 'status-approved' : ($row['status'] == 'Pending' ? 'status-pending' : 'status-rejected');
                    ?>
                    <tr>
                      <td><?php echo $row['recipient_name']; ?></td>
                      <td><?php echo $row['blood_group']; ?></td>
                      <td><?php echo $row['quantity']; ?></td>
                      <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </section>
  </div>

  <?php include "inc/footer.php"; ?>

</div>
<!-- ./wrapper -->
<?php include "inc/form_bottom_links.php"; ?>

</body>
</html>
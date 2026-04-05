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
  <?php include "inc/table_top_links.php"; ?>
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
            <h1>Blood Inventory</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card  mycard">
              <div class="card-header">
                <h3 class="card-title">Blood Inventory | View</h3>
              </div>

                <div class="row">
                    <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                            <a href="blood_inventory_add.php" class="btn  btn-primary btn-sm radius-4">
                                <i class="fas fa-plus"></i>&nbsp;&nbsp;Add Blood Group
                            </a>
                    </div>
                </div>

                  <?php
                        $_dbo=new dbOperation;
                        $_cf=new commonFunction;
                        $_ltd=new loadTableData;

                        $results_v = $_ltd->list_blood_inventory_content();
                    ?>

              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php   
        if($results_v->num_rows>0)
        {
            $sno=1;
            while($row=$results_v->fetch_assoc())
            {
                $id=$row['id'];
                $status_class = $row['quantity'] > 5 ? 'text-success' : ($row['quantity'] > 2 ? 'text-warning' : 'text-danger');
                $status_text = $row['quantity'] > 5 ? 'Good Stock' : ($row['quantity'] > 2 ? 'Low Stock' : 'Critical');
                $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
            ?>
                <tr>
                    <td><?php echo $sno; ?></td>
                    <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                    <td><?php echo $row['quantity']; ?> Units</td>
                    <td><span class="<?php echo $status_class; ?> font-weight-bold"><?php echo $status_text; ?></span></td>
                    <td><?php echo $_cf->date_time_format1($row['last_updated']); ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="blood_inventory_edit.php?id=<?= $id ?>">Update Stock</a>
                    </td>
                </tr>
            <?php
                $sno++;
            }
        }
        ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Blood Group Statistics -->
        <div class="row">
          <div class="col-md-6">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Stock Status Summary</h3>
              </div>
              <div class="card-body">
                <?php
                $results_v = $_ltd->list_blood_inventory_content();
                $good_stock = 0;
                $low_stock = 0;
                $critical_stock = 0;
                
                while($row = $results_v->fetch_assoc()) {
                    if($row['quantity'] > 5) {
                        $good_stock++;
                    } elseif($row['quantity'] > 2) {
                        $low_stock++;
                    } else {
                        $critical_stock++;
                    }
                }
                ?>
                <div class="row">
                  <div class="col-4 text-center">
                    <div class="small-box bg-success">
                      <div class="inner">
                        <h3><?php echo $good_stock; ?></h3>
                        <p>Good Stock</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-4 text-center">
                    <div class="small-box bg-warning">
                      <div class="inner">
                        <h3><?php echo $low_stock; ?></h3>
                        <p>Low Stock</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-4 text-center">
                    <div class="small-box bg-danger">
                      <div class="inner">
                        <h3><?php echo $critical_stock; ?></h3>
                        <p>Critical</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
              </div>
              <div class="card-body">
                <div class="text-center">
                  <a href="blood_inventory_report.php" class="btn btn-info btn-lg mb-3">
                    <i class="fas fa-chart-bar"></i> Generate Report
                  </a><br>
                  <a href="donor_search.php" class="btn btn-success btn-lg">
                    <i class="fas fa-search"></i> Find Donors
                  </a>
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
    <?php include "inc/table_bottom_links.php"; ?>

<script>
  $(function () {
    $('#example1').DataTable();
  });
</script>
</body>
</html>
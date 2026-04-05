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
            <h1>Search Donors</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        
        <!-- Search Form -->
        <div class="row">
          <div class="col-md-12">
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Donor Search Filters</h3>
              </div>
              <div class="card-body">
                <form method="GET" action="">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Blood Group</label>
                        <select class="form-control" name="blood_group">
                          <option value="">All Blood Groups</option>
                          <?php 
                          $_lfd = new loadFormData;
                          echo $_lfd->load($_lfd->blood_groups(), isset($_GET['blood_group']) ? $_GET['blood_group'] : ''); 
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status">
                          <option value="">All Status</option>
                          <?php echo $_lfd->load($_lfd->donor_status(), isset($_GET['status']) ? $_GET['status'] : ''); ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Can Donate Now</label>
                        <select class="form-control" name="can_donate">
                          <option value="">All Donors</option>
                          <option value="yes" <?php echo (isset($_GET['can_donate']) && $_GET['can_donate'] == 'yes') ? 'selected' : ''; ?>>Can Donate Now</option>
                          <option value="no" <?php echo (isset($_GET['can_donate']) && $_GET['can_donate'] == 'no') ? 'selected' : ''; ?>>Cannot Donate Yet</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12 text-center">
                      <button type="submit" class="btn btn-primary">Search Donors</button>
                      <a href="donor_search.php" class="btn btn-secondary">Clear Filters</a>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-12">
            <div class="card  mycard">
              <div class="card-header">
                <h3 class="card-title">Search Results</h3>
              </div>

                  <?php
                        $_dbo=new dbOperation;
                        $_cf=new commonFunction;
                        $_ltd=new loadTableData;

                        // Build search query
                        $where_conditions = ["status = 'Active'"];
                        $params = [];
                        
                        if(isset($_GET['blood_group']) && !empty($_GET['blood_group'])) {
                            $where_conditions[] = "blood_group = ?";
                            $params[] = $_GET['blood_group'];
                        }
                        
                        if(isset($_GET['status']) && !empty($_GET['status'])) {
                            $where_conditions[] = "status = ?";
                            $params[] = $_GET['status'];
                        }
                        
                        $where_clause = implode(" AND ", $where_conditions);
                        $sql_v = "SELECT * FROM donors WHERE $where_clause ORDER BY last_donation ASC";
                        
                        $results_v = mysqli_query($_dbo->_conn, $sql_v);
                    ?>

              <div class="card-body">
                <?php if($results_v && $results_v->num_rows > 0): ?>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Name</th>
                    <th>Blood Group</th>
                    <th>Age</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Last Donation</th>
                    <th>Can Donate</th>
                    <th>Compatible With</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php   
                    $sno=1;
                    $filtered_count = 0;
                    while($row=$results_v->fetch_assoc())
                    {
                        // Apply can_donate filter
                        $can_donate = $_cf->can_donate($row['last_donation']);
                        if(isset($_GET['can_donate']) && !empty($_GET['can_donate'])) {
                            if(($_GET['can_donate'] == 'yes' && !$can_donate) || ($_GET['can_donate'] == 'no' && $can_donate)) {
                                continue;
                            }
                        }
                        
                        $filtered_count++;
                        $id=$row['id'];
                        $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                        
                        // Get compatible blood groups
                        $compatible_groups = [];
                        foreach($_lfd->blood_groups() as $bg => $label) {
                            if($_cf->blood_compatibility_check($row['blood_group'], $bg)) {
                                $compatible_groups[] = $bg;
                            }
                        }
                        $compatible_text = implode(', ', $compatible_groups);
                    ?>
                        <tr>
                            <td><?php echo $sno; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                            <td><?php echo $row['age']; ?></td>
                            <td><?php echo $row['contact']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td>
                                <?php 
                                if($row['last_donation']) {
                                    echo $_cf->date_format1($row['last_donation']);
                                    echo "<br><small>(" . $_cf->days_since_last_donation($row['last_donation']) . ")</small>";
                                } else {
                                    echo "Never donated";
                                }
                                ?>
                            </td>
                            <td>
                                <?php if($can_donate): ?>
                                    <span class="badge badge-success">Yes</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">No</span>
                                    <br><small>Wait <?php echo 56 - (new DateTime())->diff(new DateTime($row['last_donation']))->days; ?> more days</small>
                                <?php endif; ?>
                            </td>
                            <td><small><?php echo $compatible_text; ?></small></td>
                            <td>
                                <a class="btn btn-info btn-sm" href="donor_show.php?id=<?= $id ?>">View Details</a>
                                <?php if($can_donate): ?>
                                <br><a class="btn btn-success btn-sm mt-1" href="tel:<?php echo $row['contact']; ?>">Call Now</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php
                        $sno++;
                    }
                  ?>
                  </tbody>
                </table>
                
                <div class="mt-3">
                    <div class="alert alert-info">
                        <strong>Search Results Summary:</strong><br>
                        Total donors found: <?php echo $filtered_count; ?><br>
                        <?php if(isset($_GET['blood_group']) && !empty($_GET['blood_group'])): ?>
                        Blood Group: <?php echo $_GET['blood_group']; ?><br>
                        <?php endif; ?>
                        <?php if(isset($_GET['can_donate']) && !empty($_GET['can_donate'])): ?>
                        Donation Eligibility: <?php echo $_GET['can_donate'] == 'yes' ? 'Can donate now' : 'Cannot donate yet'; ?><br>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="alert alert-warning text-center">
                    <h5>No donors found matching your search criteria.</h5>
                    <p>Try adjusting your search filters or <a href="donor_add.php">register new donors</a>.</p>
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
    <?php include "inc/table_bottom_links.php"; ?>

<script>
  $(function () {
    $('#example1').DataTable({
        "pageLength": 25
    });
  });
</script>
</body>
</html>
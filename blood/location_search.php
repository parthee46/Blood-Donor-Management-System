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
            <h1>Location-Based Search</h1>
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
                <h3 class="card-title">Search by Location and Blood Group</h3>
              </div>
              <div class="card-body">
                <form method="GET" action="">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Search Type</label>
                        <select class="form-control" name="search_type" id="searchType" onchange="updateSearchFields()">
                          <option value="donors" <?php echo (isset($_GET['search_type']) && $_GET['search_type'] == 'donors') ? 'selected' : ''; ?>>Donors</option>
                          <option value="recipients" <?php echo (isset($_GET['search_type']) && $_GET['search_type'] == 'recipients') ? 'selected' : ''; ?>>Recipients</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Location (City)</label>
                        <select class="form-control" name="location">
                          <option value="">All Cities</option>
                          <?php echo $_lfd->load($_lfd->cities_tamil_nadu(), isset($_GET['location']) ? $_GET['location'] : ''); ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status">
                          <option value="">All Status</option>
                          <option value="Active" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                          <option value="Inactive" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12 text-center">
                      <button type="submit" class="btn btn-primary">Search</button>
                      <a href="location_search.php" class="btn btn-secondary">Clear Filters</a>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Results -->
        <div class="row">
          <div class="col-12">
            <div class="card  mycard">
              <div class="card-header">
                <h3 class="card-title">
                    <?php 
                    $search_type = isset($_GET['search_type']) ? $_GET['search_type'] : 'donors';
                    echo ucfirst($search_type) . ' Search Results';
                    ?>
                </h3>
              </div>

                  <?php
                        $_dbo=new dbOperation;
                        $_cf=new commonFunction;
                        $_ltd=new loadTableData;

                        // Determine search type
                        $search_type = isset($_GET['search_type']) ? $_GET['search_type'] : 'donors';
                        $table = $search_type; // 'donors' or 'recipients'

                        // Build search query
                        $where_conditions = ["1=1"];
                        $params = [];
                        
                        if(isset($_GET['blood_group']) && !empty($_GET['blood_group'])) {
                            $where_conditions[] = "blood_group = '" . $_dbo->clean_input($_GET['blood_group']) . "'";
                        }
                        
                        if(isset($_GET['status']) && !empty($_GET['status'])) {
                            $where_conditions[] = "status = '" . $_dbo->clean_input($_GET['status']) . "'";
                        }
                        
                        if(isset($_GET['location']) && !empty($_GET['location'])) {
                            $location = $_dbo->clean_input($_GET['location']);
                            $where_conditions[] = "address LIKE '%$location%'";
                        }
                        
                        $where_clause = implode(" AND ", $where_conditions);
                        $sql_v = "SELECT * FROM $table WHERE $where_clause ORDER BY id DESC";
                        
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
                    <th>Location</th>
                    <?php if($search_type == 'donors'): ?>
                    <th>Last Donation</th>
                    <th>Can Donate</th>
                    <?php endif; ?>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php   
                    $sno=1;
                    while($row=$results_v->fetch_assoc())
                    {
                        $id=$row['id'];
                        $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
                        $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                        
                        // Extract city from address
                        $address_parts = explode(',', $row['address']);
                        $city = trim(end($address_parts));
                    ?>
                        <tr>
                            <td><?php echo $sno; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                            <td><?php echo $row['age']; ?></td>
                            <td><?php echo $row['contact']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $city; ?></td>
                            <?php if($search_type == 'donors'): 
                                $can_donate = $_cf->can_donate($row['last_donation']);
                            ?>
                            <td>
                                <?php 
                                if($row['last_donation']) {
                                    echo $_cf->date_format1($row['last_donation']);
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
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                            <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <a class="btn btn-info btn-sm" href="<?php echo $search_type; ?>_show.php?id=<?= $id ?>">View</a>
                                <a class="btn btn-success btn-sm" href="tel:<?php echo $row['contact']; ?>">Call</a>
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
                        Total <?php echo $search_type; ?> found: <?php echo $results_v->num_rows; ?><br>
                        <?php if(isset($_GET['blood_group']) && !empty($_GET['blood_group'])): ?>
                        Blood Group: <?php echo $_GET['blood_group']; ?><br>
                        <?php endif; ?>
                        <?php if(isset($_GET['location']) && !empty($_GET['location'])): ?>
                        Location: <?php echo $_GET['location']; ?><br>
                        <?php endif; ?>
                        <?php if(isset($_GET['status']) && !empty($_GET['status'])): ?>
                        Status: <?php echo $_GET['status']; ?><br>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php else: ?>
                <div class="alert alert-warning text-center">
                    <h5>No <?php echo $search_type; ?> found matching your search criteria.</h5>
                    <p>Try adjusting your search filters or expand your search area.</p>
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
  
  function updateSearchFields() {
      // You can add dynamic field updates here if needed
      console.log('Search type changed');
  }
</script>
</body>
</html>
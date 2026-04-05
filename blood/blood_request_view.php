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
            <h1>Blood Requests</h1>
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
                <h3 class="card-title">Blood Request | View</h3>
              </div>

                <div class="row">
                    <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                            <a href="blood_request_add.php" class="btn  btn-primary btn-sm radius-4">
                                <i class="fas fa-plus"></i>&nbsp;&nbsp;New Request
                            </a>
                    </div>
                </div>

                  <?php
                        $_dbo=new dbOperation;
                        $_cf=new commonFunction;
                        $_ltd=new loadTableData;

                        $results_v = $_ltd->list_blood_requests_content();
                    ?>

                    <?php
                    if(isset($_GET["action"]) && $_GET["action"]=="delete" && isset($_GET["id"]))
                    {
                        $id=$_GET['id'];
                        $id=intval($id);

                        $sql_d="DELETE FROM blood_requests WHERE id=$id";

                        $results_d=mysqli_query($_dbo->_conn,$sql_d);
                        if($results_d)
                        {
                            $_cf->alert("Blood request deleted successfully");
                            $_cf->redirect("blood_request_view.php");       
                        }
                        else
                        {
                            $_cf->alert("Error in delete request");
                            $_cf->redirect("blood_request_view.php");   
                        }
                    }
                    
                    // Handle approve/reject actions
                    if(isset($_GET["action"]) && ($_GET["action"]=="approve" || $_GET["action"]=="reject") && isset($_GET["id"]))
                    {
                        $id=$_GET['id'];
                        $id=intval($id);
                        $action = $_GET["action"];
                        $status = ($action == "approve") ? "Approved" : "Rejected";
                        $utime = date('Y-m-d H:i:s');
                        
                        $sql_u="UPDATE blood_requests SET status='$status', approved_date='$utime', updated_at='$utime' WHERE id=$id";
                        
                        if(mysqli_query($_dbo->_conn, $sql_u)) {
                            if($action == "approve") {
                                // Update blood inventory - reduce stock
                                $req_sql = "SELECT blood_group, quantity FROM blood_requests WHERE id=$id";
                                $req_result = mysqli_query($_dbo->_conn, $req_sql);
                                $req_row = $req_result->fetch_assoc();
                                
                                $_ltd->update_blood_inventory($_dbo->_conn, $req_row['blood_group'], -$req_row['quantity']);
                            }
                            $_cf->alert("Request $status successfully");
                            $_cf->redirect("blood_request_view.php");
                        } else {
                            $_cf->alert("Error in updating request status");
                            $_cf->redirect("blood_request_view.php");
                        }
                    }
                ?>

              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Recipient</th>
                    <th>Contact</th>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Remarks</th>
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
                $status_class = $row['status'] == 'Approved' ? 'status-approved' : ($row['status'] == 'Pending' ? 'status-pending' : 'status-rejected');
                $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
            ?>
                <tr>
                    <td><?php echo $sno; ?></td>
                    <td><?php echo $row['recipient_name']; ?></td>
                    <td><?php echo $row['recipient_contact']; ?></td>
                    <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                    <td><?php echo $row['quantity']; ?> Units</td>
                    <td><?php echo $_cf->date_format1($row['request_date']); ?></td>
                    <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                    <td><?php echo substr($row['remarks'], 0, 50) . (strlen($row['remarks']) > 50 ? '...' : ''); ?></td>
                    <td>
                        <?php if($row['status'] == 'Pending'): ?>
                        <a class="btn btn-success btn-sm" href="blood_request_view.php?action=approve&id=<?= $id ?>" onclick="return confirm('Are you sure to approve this request?')">Approve</a>
                        <a class="btn btn-warning btn-sm" href="blood_request_view.php?action=reject&id=<?= $id ?>" onclick="return confirm('Are you sure to reject this request?')">Reject</a>
                        <?php endif; ?>
                        <a class="btn btn-secondary btn-sm" href="blood_request_show.php?id=<?= $id ?>">Show</a>
                        <a class="btn btn-danger btn-sm" href="blood_request_view.php?action=delete&id=<?= $id ?>" onclick="return confirm('Are you sure delete this record')">Delete</a>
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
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
          <div class="col-sm-6"></div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card  mycard">
              <div class="card-header">
                <h3 class="card-title">Recipient | View</h3>
              </div>

                <div class="row">
                    <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                            <a href="recipient_add.php" class="btn  btn-primary btn-sm radius-4">
                                <i class="fas fa-plus"></i>&nbsp;&nbsp;Add Recipient
                            </a>
                    </div>
                </div>

                  <?php
                        $_dbo=new dbOperation;
                        $_cf=new commonFunction;
                        $_ltd=new loadTableData;

                        $results_v = $_ltd->list_recipients_content();
                    ?>

                    <?php
                    if(isset($_GET["action"]) && $_GET["action"]=="delete" && isset($_GET["id"]))
                    {
                        $id=$_GET['id'];
                        $id=intval($id);

                        $sql_d="DELETE FROM recipients WHERE id=$id";

                        $results_d=mysqli_query($_dbo->_conn,$sql_d);
                        if($results_d)
                        {
                            $_cf->alert("Recipient record successfully deleted");
                            $_cf->redirect("recipient_view.php");       
                        }
                        else
                        {
                            $_cf->alert("Error in delete recipient record");
                            $_cf->redirect("recipient_view.php");   
                        }
                    }
                ?>

              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Blood Group Required</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Request Date</th>
                    <th>Status</th>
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
                $status_class = $row['status'] == 'Active' ? 'status-active' : 'status-inactive';
                $blood_class = str_replace(['+', '-'], ['_positive', '_negative'], strtolower($row['blood_group']));
            ?>
                <tr>
                    <td><?php echo $sno; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><span class="badge blood-group-badge bg-<?php echo $blood_class; ?>"><?php echo $row['blood_group']; ?></span></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $_cf->date_format1($row['request_date']); ?></td>
                    <td><span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                    <td>
                        <a class="btn btn-success btn-sm" href="recipient_edit.php?id=<?= $id ?>">Edit</a>
                        <a class="btn btn-secondary btn-sm" href="recipient_show.php?id=<?= $id ?>">Show</a>
                        <a class="btn btn-danger btn-sm" href="recipient_view.php?action=delete&id=<?= $id ?>" onclick="return confirm('Are you sure delete this record')">Delete</a>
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
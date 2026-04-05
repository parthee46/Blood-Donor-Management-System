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
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-1">
          <div class="col-sm-6"></div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12 mx-auto">
         
            <!-- Horizontal Form -->
            <div class="card mycard">
              <div class="card-header">
                <h3 class="card-title">Admin | Show </h3>
              </div>
              <!-- /.card-header -->
            <div class="row">
                <div class="col-sm-12 text-right table-menu-button" style="padding-right: 20px; padding-top:5px">
                        <a href="admin_view.php" class="btn  btn-primary btn-sm radius-4">
                            <i class="fas fa-arrow-left"></i>&nbsp;Back
                        </a>
                </div>

            <div class="col-md-12 ">
            
<?php
    $_dbo=new dbOperation;
    $_cf=new commonFunction;
    $_lfd=new loadFormData;

/*------------------------------- get db record start (based on id) --------------------*/
if(isset($_GET["id"]))
{
    $id=$_GET['id'];
    $id=intval($id);

    $_where_count = array(  
        'id'     =>  $id
    );

    /*-----------------*Count record based on id-------*/
    if($_dbo->count_record("admins",$_where_count))
    {
        /*------------*SQL query to get record------*/
        $sql_s="SELECT * FROM admins WHERE id=$id limit 1";
        $result=mysqli_query($_dbo->_conn,$sql_s);
        $row = $result->fetch_assoc();
    }
    else
    {
        $_cf->alert("Error in fetch record");
        /*-----------*Redirect to view page------*/
        $_cf->redirect("admin_view.php");  
    }

}
else
{
    $_cf->alert("No admin record found");
    $_cf->redirect("admin_view.php");
}
/*------------------------------- get db record end --------------------*/
?>
            
              <!-- form start -->
              <form class="form-horizontal">
                
                <div class="card-body" >
                  <div style="border: 1px solid #dee2e6;padding-right:8px;padding-left:7px;">
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Username</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['username']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Full Name</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['full_name']; ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Email</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $row['email']; ?></label>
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
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Created Date</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $_cf->date_time_format1($row['created_at']); ?></label>
                  </div>
                  
                  <div class="form-group row show-page">
                    <label  class=" col-sm-5 col-form-label text-right text-lq">Last Updated</label>
                    <label  class=" col-sm-7 col-form-label text-la"><?php echo $_cf->date_time_format1($row['updated_at']); ?></label>
                  </div>
                  
                  </div>
                  
                </div>
                
                <div class="card-footer text-center">
                    <a href="admin_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">
                        <i class="fas fa-edit"></i> Edit Admin
                    </a>
                    &nbsp;&nbsp;
                    <a href="admin_view.php" class="btn btn-secondary">
                        <i class="fas fa-list"></i> View All Admins
                    </a>
                </div>
                
                <!-- /.card-footer -->
              </form>
              </div>
              
              </div>
            </div>
            <!-- /.card -->

          </div>
          <!--/.col (left) -->
         
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

  <?php include "inc/footer.php"; ?>


</div>
<!-- ./wrapper -->
<?php include "inc/form_bottom_links.php"; ?>

</body>
</html>
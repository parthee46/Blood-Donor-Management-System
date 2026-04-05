<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link" style="text-align:center;font-family:'Helvetica Neue',Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'; font-weight:bold;">
      <span class="brand-text font-weight-light text-center">BDMS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                    Dashboard
                </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-user-friends"></i>
                <p>
                    Donor Management
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="donor_view.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>View Donors</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="donor_add.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Add Donor</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-heart"></i>
                <p>
                    Recipient Management
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="recipient_view.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>View Recipients</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="recipient_add.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Add Recipient</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tint"></i>
                <p>
                    Blood Inventory
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="blood_inventory_view.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>View Inventory</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_inventory_add.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Add Blood Group</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_inventory_edit.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Update Stock</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-clipboard-list"></i>
                <p>
                    Blood Requests
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="blood_request_view.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>View Requests</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_request_add.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>New Request</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>
                    Reports
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="donor_report.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Donor Report</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="recipient_report.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Recipient Report</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_inventory_report.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Inventory Report</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_request_report.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Request Report</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-search"></i>
                <p>
                    Search
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="donor_search.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Search Donors</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="blood_availability.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Blood Availability</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="location_search.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Location Search</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                <i class="nav-icon fas fa-users-cog"></i>
                <p>
                    Admin Management
                    <i class="fas fa-angle-left right"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="admin_view.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>View Admins</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_add.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Add Admin</p>
                    </a>
                </li>
                </ul>
            </li>

            <li class="nav-header">PORTALS</li>
            <li class="nav-item">
                <a href="donor_login.php" class="nav-link" target="_blank">
                <i class="nav-icon fas fa-external-link-alt"></i>
                <p>
                    Donor Portal
                    <span class="badge badge-success right">New</span>
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="recipient_login.php" class="nav-link" target="_blank">
                <i class="nav-icon fas fa-external-link-alt"></i>
                <p>
                    Recipient Portal
                    <span class="badge badge-warning right">New</span>
                </p>
                </a>
            </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
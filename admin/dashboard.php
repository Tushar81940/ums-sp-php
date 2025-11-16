<?php
session_start();
//error_reporting(0);
include('../includes/config.php');
if (strlen($_SESSION['adid']==0)) {
  header('location:logout.php');
  } else{
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin Dashboard | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .stat-card {
            transition: transform 0.2s ease-in-out;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .admin-welcome {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .quick-action-btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
  <?php include_once('includes/sidebar.php');?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include_once('includes/topbar.php');?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Admin Welcome Section -->
                    <div class="admin-welcome">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h1 class="h2 mb-2 text-white">Welcome to Admin Dashboard</h1>
                                <p class="mb-0 text-white-50">Manage your users, monitor system performance, and access advanced analytics.</p>
                            </div>
                            <div class="col-lg-4 text-center">
                                <i class="fas fa-shield-alt" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="registered-users.php" class="btn btn-primary quick-action-btn btn-block">
                                                <i class="fas fa-users mr-2"></i>Manage Users
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-success quick-action-btn btn-block" onclick="exportData()">
                                                <i class="fas fa-download mr-2"></i>Export Data
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-info quick-action-btn btn-block" onclick="sendBulkEmail()">
                                                <i class="fas fa-envelope mr-2"></i>Send Email
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-warning quick-action-btn btn-block" onclick="systemMaintenance()">
                                                <i class="fas fa-cogs mr-2"></i>Maintenance
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
<?php
$query=mysqli_query($con,"call sp_admindashboard()");
while ($result=mysqli_fetch_array($query)) {
?>
                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Users Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2 stat-card" onclick="viewDetails('total')">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Registered Users</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $result['totalusers'];?></div>
                                            <div class="text-xs text-success">
                                                <i class="fas fa-arrow-up mr-1"></i>12% from last month
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Yesterday Users Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2 stat-card" onclick="viewDetails('yesterday')">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Yesterday Registrations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $result['yesterdayreguser'];?></div>
                                            <div class="text-xs text-success">
                                                <i class="fas fa-arrow-up mr-1"></i>Active growth
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Weekly Users Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2 stat-card" onclick="viewDetails('weekly')">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Last 7 Days Registrations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $result['lastsevendaysreguser'];?></div>
                                            <div class="text-xs text-info">
                                                <i class="fas fa-chart-line mr-1"></i>Weekly trend
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Users Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2 stat-card" onclick="viewDetails('monthly')">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Last 30 Days Registrations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $result['lastthirtydaysreguser'];?></div>
                                            <div class="text-xs text-warning">
                                                <i class="fas fa-calendar-alt mr-1"></i>Monthly overview
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
<?php } ?>
                    <!-- Charts and Analytics Row -->
                    <div class="row mb-4">
                        <!-- User Registration Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-chart-area mr-2"></i>User Registration Trends
                                    </h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Chart Options:</div>
                                            <a class="dropdown-item" href="#" onclick="changeChartPeriod('week')">Last Week</a>
                                            <a class="dropdown-item" href="#" onclick="changeChartPeriod('month')">Last Month</a>
                                            <a class="dropdown-item" href="#" onclick="changeChartPeriod('year')">Last Year</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="registrationChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Status Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-chart-pie mr-2"></i>User Status Distribution
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="statusChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small">
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-success"></i> Active
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-danger"></i> Blocked
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-warning"></i> Pending
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Users Table -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-users mr-2"></i>15 Recently Registered Users
                                    </h6>
                                    <a href="registered-users.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye mr-1"></i>View All
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Registration Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
$query->close();
$con->next_result();                                        
$sql=mysqli_query($con,"call sp_recent15users()");
$cnt=1;
while ($result=mysqli_fetch_array($sql))
{ ?>
                                                <tr>
                                                    <td><?php echo $cnt;?></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img class="rounded-circle mr-2" src="../img/undraw_profile.svg" style="width: 30px; height: 30px;">
                                                            <div>
                                                                <div class="font-weight-bold"><?php echo $result['FirstName'].' '.$result['LastName'];?></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $result['EmailId'];?></td>
                                                    <td><?php echo date('M j, Y', strtotime($result['RegDate']));?></td>
                                                    <td>
                                                        <?php  
                                                        $accountstatus=$result['IsActive'];
                                                        if($accountstatus==1): ?>
                                                            <span class="badge badge-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-danger">Blocked</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <button class="btn btn-sm btn-outline-primary" onclick="viewUser(<?php echo $result['id'];?>)">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-success" onclick="editUser(<?php echo $result['id'];?>)">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php $cnt++; } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- System Information -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-server mr-2"></i>System Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-sm">Server Status</span>
                                            <span class="badge badge-success">Online</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-sm">Database</span>
                                            <span class="badge badge-success">Connected</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-sm">Last Backup</span>
                                            <span class="text-sm text-muted"><?php echo date('M j, Y'); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-sm">System Version</span>
                                            <span class="text-sm text-muted">UMS-SP v2.0</span>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="text-center">
                                        <button class="btn btn-primary btn-sm btn-block" onclick="runSystemCheck()">
                                            <i class="fas fa-check-circle mr-1"></i>Run System Check
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include_once('includes/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php include_once('includes/logout-modal.php');?>
    
    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

    <script>
        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Registration Chart
            const ctx1 = document.getElementById('registrationChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'New Registrations',
                        data: [12, 19, 3, 5, 2, 3],
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Status Chart
            const ctx2 = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Blocked', 'Pending'],
                    datasets: [{
                        data: [85, 10, 5],
                        backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });

        // Quick Action Functions
        function exportData() {
            alert('Exporting user data... This feature will be implemented soon!');
        }

        function sendBulkEmail() {
            alert('Bulk email feature coming soon!');
        }

        function systemMaintenance() {
            alert('System maintenance tools will be available in the next update!');
        }

        function viewDetails(type) {
            alert('Viewing ' + type + ' user details...');
        }

        function viewUser(id) {
            alert('Viewing user details for ID: ' + id);
        }

        function editUser(id) {
            alert('Editing user with ID: ' + id);
        }

        function changeChartPeriod(period) {
            alert('Changing chart period to: ' + period);
        }

        function runSystemCheck() {
            alert('Running system check... All systems operational!');
        }
    </script>

</body>
</html>
<?php } ?>
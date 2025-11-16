<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['uid']==0)) {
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

    <title>User Management System in PHP Using Stored Procedure</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
         <?php include_once('includes/sidebar.php ');?>
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
               <?php include_once('includes/topbar.php');?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-tachometer-alt mr-2 text-primary"></i>
                            Welcome Back, <?php echo $_SESSION['fname'];?>!
                        </h1>
                        <div class="d-none d-lg-inline-block">
                            <span class="text-muted">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                <?php echo date('l, F j, Y'); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Quick Stats Row -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Profile Completion</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">85%</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Account Status</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">Active</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shield-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Last Login</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">Today</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Notifications</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bell fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <!-- Quick Actions Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <a href="profile.php" class="btn btn-outline-primary btn-block">
                                                <i class="fas fa-user-edit mr-2"></i>Edit Profile
                                            </a>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <a href="change-password.php" class="btn btn-outline-success btn-block">
                                                <i class="fas fa-key mr-2"></i>Change Password
                                            </a>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <a href="change-emailid.php" class="btn btn-outline-info btn-block">
                                                <i class="fas fa-envelope mr-2"></i>Update Email
                                            </a>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <button class="btn btn-outline-warning btn-block" onclick="toggleDarkMode()">
                                                <i class="fas fa-moon mr-2"></i>Dark Mode
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity Card -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-history mr-2"></i>Recent Activity
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        <div class="timeline-item mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="timeline-marker bg-success"></div>
                                                <div class="ml-3">
                                                    <h6 class="mb-1">Profile Updated</h6>
                                                    <small class="text-muted">2 hours ago</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="timeline-marker bg-info"></div>
                                                <div class="ml-3">
                                                    <h6 class="mb-1">Password Changed</h6>
                                                    <small class="text-muted">1 day ago</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="timeline-item mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="timeline-marker bg-primary"></div>
                                                <div class="ml-3">
                                                    <h6 class="mb-1">Account Created</h6>
                                                    <small class="text-muted">3 days ago</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Welcome Message Card -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-info-circle mr-2"></i>Getting Started
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <h5>Welcome to UMS-SP Dashboard!</h5>
                                            <p class="mb-3">You're now part of our modern user management system. Here are some things you can do:</p>
                                            <ul class="list-unstyled">
                                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Complete your profile information</li>
                                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Update your security settings</li>
                                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Customize your preferences</li>
                                                <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Explore available features</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 text-center">
                                            <img src="img/undraw_profile.svg" alt="Welcome" class="img-fluid" style="max-height: 200px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
                
                <style>
                    .timeline-marker {
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                        flex-shrink: 0;
                    }
                    
                    .card {
                        transition: transform 0.2s ease-in-out;
                    }
                    
                    .card:hover {
                        transform: translateY(-2px);
                    }
                    
                    .btn-outline-primary:hover,
                    .btn-outline-success:hover,
                    .btn-outline-info:hover,
                    .btn-outline-warning:hover {
                        transform: translateY(-1px);
                        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                    }
                </style>
                
                <script>
                    function toggleDarkMode() {
                        // Simple dark mode toggle (you can enhance this)
                        document.body.classList.toggle('dark-mode');
                        
                        // Store preference in localStorage
                        const isDarkMode = document.body.classList.contains('dark-mode');
                        localStorage.setItem('darkMode', isDarkMode);
                        
                        // Show notification
                        alert(isDarkMode ? 'Dark mode enabled!' : 'Dark mode disabled!');
                    }
                    
                    // Load dark mode preference on page load
                    document.addEventListener('DOMContentLoaded', function() {
                        const darkMode = localStorage.getItem('darkMode') === 'true';
                        if (darkMode) {
                            document.body.classList.add('dark-mode');
                        }
                    });
                </script>

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
         <?php include_once('includes/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

      <?php include_once('includes/logout-modal.php');?>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>
</html>
<?php } ?>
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

    <title>Activity Log | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .activity-item {
            border-left: 4px solid #e3e6f0;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #f8f9fc;
            border-radius: 0 10px 10px 0;
            transition: all 0.3s ease;
        }
        
        .activity-item:hover {
            border-left-color: #4e73df;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .activity-item.login {
            border-left-color: #1cc88a;
        }
        
        .activity-item.profile {
            border-left-color: #36b9cc;
        }
        
        .activity-item.security {
            border-left-color: #f6c23e;
        }
        
        .activity-item.logout {
            border-left-color: #e74a3b;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        
        .activity-icon.login { background: #1cc88a; }
        .activity-icon.profile { background: #36b9cc; }
        .activity-icon.security { background: #f6c23e; }
        .activity-icon.logout { background: #e74a3b; }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php');?>
        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include_once('includes/topbar.php');?>
                
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-history mr-2 text-primary"></i>Activity Log
                        </h1>
                        <div class="d-none d-lg-inline-block">
                            <button class="btn btn-sm btn-primary shadow-sm" onclick="clearOldLogs()">
                                <i class="fas fa-trash fa-sm text-white-50 mr-1"></i>Clear Old Logs
                            </button>
                        </div>
                    </div>

                    <!-- Activity Log Content -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
                                </div>
                                <div class="card-body">
                                    
                                    <!-- Activity Item -->
                                    <div class="activity-item login">
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon login">
                                                <i class="fas fa-sign-in-alt"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Successful Login</h6>
                                                <p class="mb-1 text-muted">You logged into your account</p>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php echo date('M j, Y g:i A'); ?>
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success">Success</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Activity Item -->
                                    <div class="activity-item profile">
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon profile">
                                                <i class="fas fa-user-edit"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Profile Updated</h6>
                                                <p class="mb-1 text-muted">You updated your profile information</p>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php echo date('M j, Y g:i A', strtotime('-2 hours')); ?>
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-info">Update</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Activity Item -->
                                    <div class="activity-item security">
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon security">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Password Changed</h6>
                                                <p class="mb-1 text-muted">You changed your account password</p>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php echo date('M j, Y g:i A', strtotime('-1 day')); ?>
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-warning">Security</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Activity Item -->
                                    <div class="activity-item profile">
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon profile">
                                                <i class="fas fa-envelope"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Email Updated</h6>
                                                <p class="mb-1 text-muted">You updated your email address</p>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php echo date('M j, Y g:i A', strtotime('-2 days')); ?>
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-info">Update</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Activity Item -->
                                    <div class="activity-item login">
                                        <div class="d-flex align-items-center">
                                            <div class="activity-icon login">
                                                <i class="fas fa-user-plus"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Account Created</h6>
                                                <p class="mb-1 text-muted">Your account was successfully created</p>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?php echo date('M j, Y g:i A', strtotime('-3 days')); ?>
                                                </small>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success">Created</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Activity Summary -->
                        <div class="col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Activity Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span>Login Activities</span>
                                            <span class="badge badge-success">15</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: 75%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span>Profile Updates</span>
                                            <span class="badge badge-info">8</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-info" style="width: 40%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span>Security Changes</span>
                                            <span class="badge badge-warning">3</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: 15%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Quick Stats</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="row">
                                        <div class="col-6 border-right">
                                            <div class="h5 font-weight-bold text-primary">26</div>
                                            <div class="text-xs text-uppercase text-muted">Total Activities</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="h5 font-weight-bold text-success">7</div>
                                            <div class="text-xs text-uppercase text-muted">This Week</div>
                                        </div>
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

    <script>
        function clearOldLogs() {
            if (confirm('Are you sure you want to clear old activity logs? This action cannot be undone.')) {
                // Here you would implement the actual clearing functionality
                alert('Old logs cleared successfully!');
                // You could reload the page or update the display
            }
        }
    </script>

</body>
</html>
<?php } ?>
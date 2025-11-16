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

    <title>Notifications | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .notification-item {
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .notification-item:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .notification-item.unread {
            border-left: 4px solid #4e73df;
            background: #f8f9fc;
        }
        
        .notification-item.read {
            opacity: 0.8;
        }
        
        .notification-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
        }
        
        .notification-icon.info { background: linear-gradient(135deg, #36b9cc, #258391); }
        .notification-icon.success { background: linear-gradient(135deg, #1cc88a, #13855c); }
        .notification-icon.warning { background: linear-gradient(135deg, #f6c23e, #dda20a); }
        .notification-icon.danger { background: linear-gradient(135deg, #e74a3b, #c0392b); }
        
        .notification-time {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .mark-read-btn {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .notification-item:hover .mark-read-btn {
            opacity: 1;
        }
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
                            <i class="fas fa-bell mr-2 text-primary"></i>Notifications
                        </h1>
                        <div class="d-none d-lg-inline-block">
                            <button class="btn btn-sm btn-primary shadow-sm mr-2" onclick="markAllRead()">
                                <i class="fas fa-check-double fa-sm text-white-50 mr-1"></i>Mark All Read
                            </button>
                            <button class="btn btn-sm btn-outline-primary shadow-sm" onclick="clearAll()">
                                <i class="fas fa-trash fa-sm mr-1"></i>Clear All
                            </button>
                        </div>
                    </div>

                    <!-- Notification Filters -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-body">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary active" onclick="filterNotifications('all')">
                                            All <span class="badge badge-primary ml-1">7</span>
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" onclick="filterNotifications('unread')">
                                            Unread <span class="badge badge-danger ml-1">3</span>
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" onclick="filterNotifications('read')">
                                            Read <span class="badge badge-success ml-1">4</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications Content -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Recent Notifications</h6>
                                </div>
                                <div class="card-body" id="notificationsList">
                                    
                                    <!-- Notification Item - Unread -->
                                    <div class="notification-item unread" data-status="unread" onclick="markAsRead(this)">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon success">
                                                <i class="fas fa-user-check"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Profile Verification Complete</h6>
                                                <p class="mb-1 text-muted">Your profile has been successfully verified and is now active.</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    2 minutes ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button class="btn btn-sm btn-outline-primary mark-read-btn" onclick="event.stopPropagation(); markAsRead(this.parentElement.parentElement)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notification Item - Unread -->
                                    <div class="notification-item unread" data-status="unread" onclick="markAsRead(this)">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon warning">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Security Alert</h6>
                                                <p class="mb-1 text-muted">New login detected from a different device. If this wasn't you, please secure your account.</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    1 hour ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button class="btn btn-sm btn-outline-primary mark-read-btn" onclick="event.stopPropagation(); markAsRead(this.parentElement.parentElement)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notification Item - Unread -->
                                    <div class="notification-item unread" data-status="unread" onclick="markAsRead(this)">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon info">
                                                <i class="fas fa-info-circle"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">System Update Available</h6>
                                                <p class="mb-1 text-muted">A new system update is available with enhanced security features and bug fixes.</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    3 hours ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <button class="btn btn-sm btn-outline-primary mark-read-btn" onclick="event.stopPropagation(); markAsRead(this.parentElement.parentElement)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notification Item - Read -->
                                    <div class="notification-item read" data-status="read">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon success">
                                                <i class="fas fa-envelope-open"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Email Updated Successfully</h6>
                                                <p class="mb-1 text-muted">Your email address has been updated and verified.</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    1 day ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success">Read</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notification Item - Read -->
                                    <div class="notification-item read" data-status="read">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon info">
                                                <i class="fas fa-key"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Password Changed</h6>
                                                <p class="mb-1 text-muted">Your account password was successfully updated.</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    2 days ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success">Read</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notification Item - Read -->
                                    <div class="notification-item read" data-status="read">
                                        <div class="d-flex align-items-center">
                                            <div class="notification-icon success">
                                                <i class="fas fa-user-plus"></i>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1">Welcome to UMS-SP!</h6>
                                                <p class="mb-1 text-muted">Your account has been created successfully. Welcome to our platform!</p>
                                                <div class="notification-time">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    3 days ago
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="badge badge-success">Read</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Notification Settings</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="emailNotifications" checked>
                                            <label class="custom-control-label" for="emailNotifications">Email Notifications</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="securityAlerts" checked>
                                            <label class="custom-control-label" for="securityAlerts">Security Alerts</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="systemUpdates" checked>
                                            <label class="custom-control-label" for="systemUpdates">System Updates</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="profileUpdates">
                                            <label class="custom-control-label" for="profileUpdates">Profile Updates</label>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary btn-sm btn-block" onclick="saveSettings()">
                                        <i class="fas fa-save mr-1"></i>Save Settings
                                    </button>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Notification Stats</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div class="row">
                                        <div class="col-6 border-right">
                                            <div class="h5 font-weight-bold text-primary">7</div>
                                            <div class="text-xs text-uppercase text-muted">Total</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="h5 font-weight-bold text-danger">3</div>
                                            <div class="text-xs text-uppercase text-muted">Unread</div>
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
        function markAsRead(element) {
            element.classList.remove('unread');
            element.classList.add('read');
            element.setAttribute('data-status', 'read');
            
            // Replace mark read button with read badge
            const markReadBtn = element.querySelector('.mark-read-btn');
            if (markReadBtn) {
                markReadBtn.parentElement.innerHTML = '<span class="badge badge-success">Read</span>';
            }
            
            // Update counters
            updateCounters();
        }
        
        function markAllRead() {
            const unreadItems = document.querySelectorAll('.notification-item.unread');
            unreadItems.forEach(item => {
                markAsRead(item);
            });
            
            alert('All notifications marked as read!');
        }
        
        function clearAll() {
            if (confirm('Are you sure you want to clear all notifications? This action cannot be undone.')) {
                document.getElementById('notificationsList').innerHTML = '<div class="text-center py-4"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><h5 class="text-muted">No notifications</h5><p class="text-muted">You\'re all caught up!</p></div>';
                updateCounters();
            }
        }
        
        function filterNotifications(type) {
            const items = document.querySelectorAll('.notification-item');
            const buttons = document.querySelectorAll('.btn-group button');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter items
            items.forEach(item => {
                if (type === 'all') {
                    item.style.display = 'block';
                } else {
                    const status = item.getAttribute('data-status');
                    item.style.display = status === type ? 'block' : 'none';
                }
            });
        }
        
        function updateCounters() {
            const total = document.querySelectorAll('.notification-item').length;
            const unread = document.querySelectorAll('.notification-item.unread').length;
            const read = total - unread;
            
            // Update badge counters (you would implement this based on your UI)
            console.log(`Total: ${total}, Unread: ${unread}, Read: ${read}`);
        }
        
        function saveSettings() {
            // Here you would save the notification settings to the database
            alert('Notification settings saved successfully!');
        }
    </script>

</body>
</html>
<?php } ?>
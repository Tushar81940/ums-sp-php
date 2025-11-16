        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="welcome.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div class="sidebar-brand-text mx-3">UMS-SP</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="welcome.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Profile Management
            </div>

            <!-- Nav Item - Profile -->
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fas fa-fw fa-user-circle"></i>
                    <span>My Profile</span></a>
            </li>

            <!-- Nav Item - Edit Profile -->
            <li class="nav-item">
                <a class="nav-link" href="edit-profile.php">
                    <i class="fas fa-fw fa-user-edit"></i>
                    <span>Edit Profile</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Security
            </div>

            <!-- Nav Item - Change Password -->
            <li class="nav-item">
                <a class="nav-link" href="change-password.php">
                    <i class="fas fa-fw fa-key"></i>
                    <span>Change Password</span></a>
            </li>

            <!-- Nav Item - Change Email -->
            <li class="nav-item">
                <a class="nav-link" href="change-emailid.php">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Update Email</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Features
            </div>

            <!-- Nav Item - Activity Log -->
            <li class="nav-item">
                <a class="nav-link" href="activity-log.php">
                    <i class="fas fa-fw fa-history"></i>
                    <span>Activity Log</span></a>
            </li>

            <!-- Nav Item - Notifications -->
            <li class="nav-item">
                <a class="nav-link" href="notifications.php">
                    <i class="fas fa-fw fa-bell"></i>
                    <span>Notifications</span>
                    <span class="badge badge-danger badge-counter">3</span></a>
            </li>

            <!-- Nav Item - Settings -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSettings"
                    aria-expanded="true" aria-controls="collapseSettings">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Settings</span>
                </a>
                <div id="collapseSettings" class="collapse" aria-labelledby="headingSettings" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Preferences:</h6>
                        <a class="collapse-item" href="preferences.php">
                            <i class="fas fa-sliders-h fa-sm mr-2"></i>General
                        </a>
                        <a class="collapse-item" href="privacy-settings.php">
                            <i class="fas fa-shield-alt fa-sm mr-2"></i>Privacy
                        </a>
                        <a class="collapse-item" href="theme-settings.php">
                            <i class="fas fa-palette fa-sm mr-2"></i>Theme
                        </a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Help -->
            <li class="nav-item">
                <a class="nav-link" href="help.php">
                    <i class="fas fa-fw fa-question-circle"></i>
                    <span>Help & Support</span></a>
            </li>

            <!-- Nav Item - Logout -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- User Info Card -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
                <p class="text-center mb-2"><strong>UMS-SP Pro</strong> features coming soon!</p>
                <a class="btn btn-success btn-sm" href="#" onclick="showComingSoon()">Upgrade Now!</a>
            </div>

        </ul>
        <!-- End of Sidebar -->
        
        <script>
            function showComingSoon() {
                alert('Pro features coming soon! Stay tuned for advanced analytics, custom themes, and more!');
            }
        </script>

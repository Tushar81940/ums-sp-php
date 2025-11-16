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

    <title>Help & Support | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .help-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .help-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .help-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
        }
        
        .help-icon.primary { background: linear-gradient(135deg, #4e73df, #224abe); }
        .help-icon.success { background: linear-gradient(135deg, #1cc88a, #13855c); }
        .help-icon.info { background: linear-gradient(135deg, #36b9cc, #258391); }
        .help-icon.warning { background: linear-gradient(135deg, #f6c23e, #dda20a); }
        
        .faq-item {
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .faq-header {
            background: #f8f9fc;
            padding: 1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .faq-header:hover {
            background: #eaecf4;
        }
        
        .faq-content {
            padding: 1rem;
            display: none;
            background: white;
        }
        
        .contact-form {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 2rem;
            color: white;
        }
        
        .form-control-white {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
        }
        
        .form-control-white::placeholder {
            color: rgba(255,255,255,0.7);
        }
        
        .form-control-white:focus {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.5);
            color: white;
            box-shadow: none;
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
                            <i class="fas fa-question-circle mr-2 text-primary"></i>Help & Support
                        </h1>
                    </div>

                    <!-- Help Categories -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card help-card text-center" onclick="scrollToSection('getting-started')">
                                <div class="card-body">
                                    <div class="help-icon primary">
                                        <i class="fas fa-rocket"></i>
                                    </div>
                                    <h5 class="card-title">Getting Started</h5>
                                    <p class="card-text text-muted">Learn the basics of using UMS-SP</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card help-card text-center" onclick="scrollToSection('account-management')">
                                <div class="card-body">
                                    <div class="help-icon success">
                                        <i class="fas fa-user-cog"></i>
                                    </div>
                                    <h5 class="card-title">Account Management</h5>
                                    <p class="card-text text-muted">Manage your profile and settings</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card help-card text-center" onclick="scrollToSection('security')">
                                <div class="card-body">
                                    <div class="help-icon info">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h5 class="card-title">Security</h5>
                                    <p class="card-text text-muted">Keep your account secure</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card help-card text-center" onclick="scrollToSection('troubleshooting')">
                                <div class="card-body">
                                    <div class="help-icon warning">
                                        <i class="fas fa-tools"></i>
                                    </div>
                                    <h5 class="card-title">Troubleshooting</h5>
                                    <p class="card-text text-muted">Solve common issues</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Frequently Asked Questions</h6>
                                </div>
                                <div class="card-body">
                                    
                                    <!-- Getting Started Section -->
                                    <div id="getting-started" class="mb-4">
                                        <h5 class="text-primary mb-3">
                                            <i class="fas fa-rocket mr-2"></i>Getting Started
                                        </h5>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">How do I create an account?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>To create an account, click on the "Sign Up" button on the homepage, fill in your details including first name, last name, email, and password, then click "Create Account". You'll receive a confirmation email to verify your account.</p>
                                            </div>
                                        </div>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">What features are available in UMS-SP?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>UMS-SP offers profile management, password security, activity logging, notifications, admin dashboard, user analytics, and much more. Explore the sidebar menu to discover all available features.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Account Management Section -->
                                    <div id="account-management" class="mb-4">
                                        <h5 class="text-success mb-3">
                                            <i class="fas fa-user-cog mr-2"></i>Account Management
                                        </h5>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">How do I update my profile information?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>Go to "My Profile" in the sidebar menu, then click "Edit Profile". You can update your personal information, contact details, and other profile settings from there.</p>
                                            </div>
                                        </div>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">Can I change my email address?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>Yes, you can update your email address by going to "Update Email" in the sidebar menu. You'll need to verify the new email address before the change takes effect.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Security Section -->
                                    <div id="security" class="mb-4">
                                        <h5 class="text-info mb-3">
                                            <i class="fas fa-shield-alt mr-2"></i>Security
                                        </h5>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">How do I change my password?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>Navigate to "Change Password" in the sidebar menu. Enter your current password and your new password twice for confirmation. Make sure to use a strong password with a mix of letters, numbers, and symbols.</p>
                                            </div>
                                        </div>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">What should I do if I forgot my password?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>Click on "Forgot Password?" on the login page. Enter your email address and you'll receive instructions to reset your password. Follow the link in the email to create a new password.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Troubleshooting Section -->
                                    <div id="troubleshooting" class="mb-4">
                                        <h5 class="text-warning mb-3">
                                            <i class="fas fa-tools mr-2"></i>Troubleshooting
                                        </h5>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">I can't log into my account. What should I do?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>First, make sure you're using the correct email and password. If you've forgotten your password, use the "Forgot Password?" link. If you're still having trouble, contact our support team using the form below.</p>
                                            </div>
                                        </div>
                                        
                                        <div class="faq-item">
                                            <div class="faq-header" onclick="toggleFaq(this)">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">The website is loading slowly. How can I fix this?</h6>
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                            <div class="faq-content">
                                                <p>Try clearing your browser cache and cookies, disable browser extensions temporarily, or try using a different browser. If the problem persists, it might be a server issue - please contact support.</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Contact Support -->
                        <div class="col-lg-4">
                            <div class="contact-form mb-4">
                                <h5 class="text-white mb-3">
                                    <i class="fas fa-headset mr-2"></i>Contact Support
                                </h5>
                                <p class="text-white-50 mb-4">Can't find what you're looking for? Send us a message and we'll get back to you within 24 hours.</p>
                                
                                <form id="supportForm">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-white" placeholder="Your Name" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control form-control-white" placeholder="Your Email" required>
                                    </div>
                                    <div class="form-group">
                                        <select class="form-control form-control-white" required>
                                            <option value="">Select Category</option>
                                            <option value="account">Account Issues</option>
                                            <option value="technical">Technical Problems</option>
                                            <option value="feature">Feature Request</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <textarea class="form-control form-control-white" rows="4" placeholder="Describe your issue or question..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-light btn-block">
                                        <i class="fas fa-paper-plane mr-2"></i>Send Message
                                    </button>
                                </form>
                            </div>

                            <!-- Quick Links -->
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Quick Links</h6>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        <a href="profile.php" class="list-group-item list-group-item-action">
                                            <i class="fas fa-user mr-2 text-primary"></i>My Profile
                                        </a>
                                        <a href="change-password.php" class="list-group-item list-group-item-action">
                                            <i class="fas fa-key mr-2 text-success"></i>Change Password
                                        </a>
                                        <a href="activity-log.php" class="list-group-item list-group-item-action">
                                            <i class="fas fa-history mr-2 text-info"></i>Activity Log
                                        </a>
                                        <a href="notifications.php" class="list-group-item list-group-item-action">
                                            <i class="fas fa-bell mr-2 text-warning"></i>Notifications
                                        </a>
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
        function toggleFaq(element) {
            const content = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            if (content.style.display === 'block') {
                content.style.display = 'none';
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                // Close all other FAQ items
                document.querySelectorAll('.faq-content').forEach(item => {
                    item.style.display = 'none';
                });
                document.querySelectorAll('.faq-header i').forEach(icon => {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                });
                
                // Open clicked item
                content.style.display = 'block';
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }
        
        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({
                behavior: 'smooth'
            });
        }
        
        document.getElementById('supportForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would normally send the form data to your server
            alert('Thank you for contacting us! We\'ll get back to you within 24 hours.');
            
            // Reset form
            this.reset();
        });
    </script>

</body>
</html>
<?php } ?>
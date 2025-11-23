<?php
// login.php
// Purpose: Authenticate users and start a session on success.
// Notes:
// - This file currently uses a stored procedure `sp_userlogin` which should
//   validate credentials server-side. Be careful with concatenated SQL —
//   prefer prepared statements or parameterized calls to avoid injection.
// - Passwords are hashed with MD5 here; MD5 is not secure. Consider using
//   `password_hash()` / `password_verify()` with bcrypt/argon2 for production.

session_start();
include('includes/config.php');
if (isset($_POST['login'])) {
    $email = $_POST['emailid'];
    // Avoid relying solely on MD5 — migrate to stronger hashing algorithms.
    $password = md5($_POST['loginpassword']);

    // NOTE: the stored procedure call is application-specific. If possible,
    // use parameterized queries or prepared statements instead of embedding
    // variables directly into the query string.
    $query = mysqli_query($con, "call sp_userlogin('$email','$password')");
    $num = mysqli_fetch_array($query);
    if ($num > 0) {
        // Store minimal session data. Avoid storing sensitive values.
        $_SESSION['uid'] = $num['id'];
        $_SESSION['fname'] = $num['FirstName'];
        header("location:welcome.php");
    } else {
        echo "<script>alert('Invalid login details');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <!-- Enhanced Login Styles -->
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--primary-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .login-image-side {
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .login-image-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="3" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="70" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
        }
        
        .login-icon {
            font-size: 8rem;
            color: rgba(255,255,255,0.9);
            z-index: 2;
            position: relative;
        }
        
        .login-form-side {
            padding: 3rem;
        }
        
        .login-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .login-subtitle {
            color: #7f8c8d;
            margin-bottom: 2rem;
        }
        
        .form-control-modern {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control-modern:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
        }
        
        .btn-login {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .login-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .login-links a:hover {
            color: #764ba2;
            text-decoration: none;
        }
        
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .floating-element {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-element:nth-child(1) { width: 60px; height: 60px; top: 20%; left: 20%; animation-delay: 0s; }
        .floating-element:nth-child(2) { width: 40px; height: 40px; top: 60%; left: 70%; animation-delay: 2s; }
        .floating-element:nth-child(3) { width: 80px; height: 80px; top: 70%; left: 30%; animation-delay: 4s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>

</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-10">
                <div class="login-container">
                    <div class="row no-gutters">
                        <div class="col-lg-6 login-image-side">
                            <div class="floating-elements">
                                <div class="floating-element"></div>
                                <div class="floating-element"></div>
                                <div class="floating-element"></div>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-user-shield login-icon"></i>
                                <h3 class="text-white mt-3 font-weight-bold">Secure Login</h3>
                                <p class="text-white-50">Access your account safely</p>
                            </div>
                        </div>
                        <div class="col-lg-6 login-form-side">
                            <div class="text-center mb-4">
                                <h2 class="login-title">Welcome Back!</h2>
                                <p class="login-subtitle">Sign in to your account</p>
                            </div>
                            
                            <form method="post">
                                <div class="form-group">
                                    <label class="font-weight-600 text-muted mb-2">
                                        <i class="fas fa-envelope mr-2"></i>Email Address
                                    </label>
                                    <input type="email" class="form-control form-control-modern"
                                        placeholder="Enter your email address" name="emailid" required="true">
                                </div>
                                
                                <div class="form-group">
                                    <label class="font-weight-600 text-muted mb-2">
                                        <i class="fas fa-lock mr-2"></i>Password
                                    </label>
                                    <input type="password" class="form-control form-control-modern"
                                        placeholder="Enter your password" name="loginpassword" required="true">
                                </div>
                                
                                <button type="submit" name="login" class="btn btn-login btn-block text-white mb-4">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                                </button>
                            </form>
                            
                            <div class="login-links text-center">
                                <div class="mb-2">
                                    <a href="password-recovery.php">
                                        <i class="fas fa-key mr-1"></i>Forgot Password?
                                    </a>
                                </div>
                                <div>
                                    <a href="signup.php">
                                        <i class="fas fa-user-plus mr-1"></i>Create New Account
                                    </a>
                                </div>
                                <div class="mt-3">
                                    <a href="index.php" class="text-muted">
                                        <i class="fas fa-arrow-left mr-1"></i>Back to Home
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
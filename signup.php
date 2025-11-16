<?php
//db Connection file
include('includes/config.php');
//code for signup
if(isset($_POST['signup']))
{
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$email=$_POST['emailid'];
$password=md5($_POST['inputpass']);
$isactive=1;
//checking email if already exists
   $ret=mysqli_query($con, "call sp_checkemailavailabilty('$email')");
    $result=mysqli_num_rows($ret);
    if($result>0){

echo "<script>alert('This email id already associated with another account');</script>";
    }else{
         $ret->close();
         $con->next_result();
    $query=mysqli_query($con,"call sp_signup('$fname','$lname','$email','$password','$isactive')");
    if ($query) {
  
    echo "<script>alert('You have successfully registered');</script>";
    echo "<script>window.location.href='signup.php'</script>";
  }
  else
    {
      
      echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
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

    <title>Sign Up | UMS-SP</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <!-- Enhanced Signup Styles -->
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--secondary-gradient);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .signup-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        
        .signup-image-side {
            background: var(--secondary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            min-height: 600px;
        }
        
        .signup-form-side {
            padding: 3rem;
        }
        
        .signup-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .signup-subtitle {
            color: #7f8c8d;
            margin-bottom: 2rem;
        }
        
        .form-control-modern {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control-modern:focus {
            border-color: #f093fb;
            box-shadow: 0 0 0 0.2rem rgba(240, 147, 251, 0.25);
            background: white;
        }
        
        .btn-signup {
            background: var(--secondary-gradient);
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(240, 147, 251, 0.3);
        }
        
        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(240, 147, 251, 0.4);
        }
        
        .signup-links a {
            color: #f093fb;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .signup-links a:hover {
            color: #f5576c;
            text-decoration: none;
        }
        
        .signup-icon {
            font-size: 6rem;
            color: rgba(255,255,255,0.9);
        }
        
        .form-row .col-sm-6 {
            padding-left: 7.5px;
            padding-right: 7.5px;
        }
    </style>
<script type="text/javascript">
function checkpass()
{
if(document.signup.inputpass.value!=document.signup.repeatpass.value)
{
alert('New Password and Repeat Password field does not match');
document.signup.repeatpass.focus();
return false;
}
return true;
}   

</script>
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-11 col-lg-12 col-md-10">
                <div class="signup-container">
                    <div class="row no-gutters">
                        <div class="col-lg-5 signup-image-side d-none d-lg-flex">
                            <div class="text-center">
                                <i class="fas fa-user-plus signup-icon"></i>
                                <h3 class="text-white mt-3 font-weight-bold">Join UMS-SP</h3>
                                <p class="text-white-50">Create your account and get started</p>
                            </div>
                        </div>
                        <div class="col-lg-7 signup-form-side">
                            <div class="text-center mb-4">
                                <h2 class="signup-title">Create Account</h2>
                                <p class="signup-subtitle">Join our modern user management platform</p>
                            </div>
                            
                            <form name="signup" method="post" onsubmit="return checkpass();">
                                <div class="form-row">
                                    <div class="col-sm-6 mb-3">
                                        <label class="font-weight-600 text-muted mb-2">
                                            <i class="fas fa-user mr-2"></i>First Name
                                        </label>
                                        <input type="text" class="form-control form-control-modern" 
                                            placeholder="Enter first name" name="fname" required="true">
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="font-weight-600 text-muted mb-2">
                                            <i class="fas fa-user mr-2"></i>Last Name
                                        </label>
                                        <input type="text" class="form-control form-control-modern" 
                                            placeholder="Enter last name" name="lname" required="true">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="font-weight-600 text-muted mb-2">
                                        <i class="fas fa-envelope mr-2"></i>Email Address
                                    </label>
                                    <input type="email" class="form-control form-control-modern" 
                                        placeholder="Enter email address" name="emailid" required="true">
                                </div>
                                
                                <div class="form-row">
                                    <div class="col-sm-6 mb-3">
                                        <label class="font-weight-600 text-muted mb-2">
                                            <i class="fas fa-lock mr-2"></i>Password
                                        </label>
                                        <input type="password" class="form-control form-control-modern" 
                                            placeholder="Create password" name="inputpass" required="true">
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="font-weight-600 text-muted mb-2">
                                            <i class="fas fa-lock mr-2"></i>Confirm Password
                                        </label>
                                        <input type="password" class="form-control form-control-modern" 
                                            placeholder="Confirm password" name="repeatpass" required="true">
                                    </div>
                                </div>
                                
                                <button type="submit" name="signup" class="btn btn-signup btn-block text-white mb-4">
                                    <i class="fas fa-user-plus mr-2"></i>Create Account
                                </button>
                            </form>
                            
                            <div class="signup-links text-center">
                                <div class="mb-2">
                                    <a href="password-recovery.php">
                                        <i class="fas fa-key mr-1"></i>Forgot Password?
                                    </a>
                                </div>
                                <div>
                                    <a href="login.php">
                                        <i class="fas fa-sign-in-alt mr-1"></i>Already have an account? Login!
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
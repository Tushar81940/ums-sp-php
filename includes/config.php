<?php
/*
  File: includes/config.php
  Purpose: Creates a mysqli connection to the application database.
  Notes / Recommendations:
  - Credentials are currently hard-coded. For security, move credentials
    to environment variables and load them (e.g. via getenv()).
  - Consider using PDO with prepared statements for database work.
*/

$con = mysqli_connect("localhost", "root", "", "umspsdb");
if (mysqli_connect_errno()) {
    // Connection failed — output a clear message for local debugging.
    // In production, avoid echoing DB errors; log them instead.
    echo "Connection Fail: " . mysqli_connect_error();
}

?>

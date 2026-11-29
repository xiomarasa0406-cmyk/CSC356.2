<?php
// Start the employee session
session_start();

// Connect to the database
require_once 'datebase.php';

// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userid = $_POST["userid"];
    $password = $_POST["password"];

    // Find the employee in the database
    $sql = "SELECT * FROM employees WHERE empolyee_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $userid);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $employee = mysqli_fetch_assoc($result);

    // Check the employee's password
    if ($employee && password_verify($password, $employee["password"] ?? "")) {

        // Save the successful login in the session
        session_regenerate_id(true);
        $_SESSION["loggedin"] = true;
        $_SESSION["name"] = $employee["name"];

        // Send the employee to the private page
        header("Location: intranet.php");
        exit();

    } else {
        echo "Invalid employee ID or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Luz</title>
    <script src="login.js"></script>
    <link rel="stylesheet" href="main.css">

</head>
<body>

<!-- Navigation menu -->
<nav>
    <a href="mar.php">Home</a>
    <a href="application.php">Pilot Application</a>
    <a href="mar_countdown.php">Mars Countdown</a>
    <a href="login.php">Employee Login</a>
</nav>
 <!-- Employee login section -->
<div class="login-box">

    <h1>La Luz</h1>
    <h2>Welcome, La Luz Crew!</h2>

    <p>Your journey beyond Earth begins here.</p>

    <p>Please enter your assigned employee ID and password
    to access flight information, company announcements,
    and your private employee portal.</p>

    <!-- Employee login form -->
    <form method="POST" action="login.php" onsubmit="return validateLogin()">

        <label for="userid">Employee ID:</label>
        <input type="text" name="userid" id="userid"
        placeholder="Enter your employee ID">

        <br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password"
        placeholder="Enter your password">

        <br><br>

        <button type="submit">Log In</button>

    </form>

    <p>Having trouble logging in? Contact your supervisor.</p>

</div>
    
</body>
</html>
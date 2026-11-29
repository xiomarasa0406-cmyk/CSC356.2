<?php
// Start the session
session_start();
// Log out the employee
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Prevent access if the employee is not logged in
if (empty($_SESSION["loggedin"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>La Luz Employee Portal</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

    <!-- Employee dashboard -->
<div class="employee-portal">

    <h1>La Luz Employee Portal</h1>

    <!-- Display the employee's name -->
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>

    <p>Welcome aboard! Stay connected with upcoming
    missions, flight information, and company updates.</p>

    <!-- Upcoming flight information -->
    <div class="employee-card">
        <h2>Upcoming Flight</h2>
        <p>Destination: Mars</p>
        <p>Departure: December 24</p>
        <p>Spacecraft: Luna Star</p>
        <p>Passenger Capacity: 50</p>
        <p>Passengers Booked: 38</p>
        <p>Departure Location: Earth Gateway, Florida</p>
    </div>

    <!-- Employee announcements -->
    <div class="employee-card">
        <h2>Employee Announcements</h2>
        <p>All crew members must arrive 3 hours before launch.</p>
        <p>Remember to bring your employee identification.</p>
    </div>

    <!-- Employee logout -->
    <a class="logout-button" href="intranet.php?logout=1">Logout</a>

</div>
</body>
</html>
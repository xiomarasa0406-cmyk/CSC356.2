<?php 
// this is what is connect to the la luz database i did from the last assignment.
$conn = mysqli_connect("localhost", "root", "", "la_luz_mars");
if (!$conn) {
    // this checks if the connection to the database was successful. If not, it will display an error message and terminate the script.
    die("Connection failed: " . mysqli_connect_error());
}
<?php
// 1. Database Configuration
$servername = "localhost";
$db_user = "root";             // Replace with your actual MySQL username if different
$db_pass = "";                 // Replace with your actual MySQL password if different
$dbname = "chemmaze_db";       // Matched to your database name

// Create connection
$conn = new mysqli($servername, $db_user, $db_pass, $dbname);

// Check connection
if ($conn->connect_error) {
    header("HTTP/1.1 500 Internal Server Error");
    echo "Connection failed: " . $conn->connect_error;
    exit();
}

// 2. Validate incoming POST data sent from App Inventor
if (isset($_POST['chemist_id']) && isset($_POST['new_user']) && isset($_POST['new_pass'])) {
    
    // Sanitize user inputs to prevent SQL Injection
    $chemist_id = mysqli_real_escape_string($conn, $_POST['chemist_id']);
    $new_user = mysqli_real_escape_string($conn, $_POST['new_user']);
    $raw_password = $_POST['new_pass'];
    
    // Hash the password using BCRYPT to match your existing rows securely
    $hashed_password = password_hash($raw_password, PASSWORD_BCRYPT);

    // 3. Update Query matched exactly to your schema
    $sql = "UPDATE `chemist` SET `Username`='$new_user', `Password`='$hashed_password' WHERE `Chemist_ID`='$chemist_id'";

    if ($conn->query($sql) === TRUE) {
        // Echoing a success text sends a 200 OK response code back to App Inventor
        echo "SUCCESS"; 
    } else {
        header("HTTP/1.1 500 Internal Server Error");
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("HTTP/1.1 400 Bad Request");
    echo "Missing parameters";
}

$conn->close();
?>
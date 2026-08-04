<?php
header('Content-Type: application/json');

$host = "localhost";
$db_user = "root";          
$db_pass = "";              
$db_name = "chemmaze_db";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get the POST data from MIT App Inventor
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($username) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Please enter both username and password"]);
    exit();
}

// 1. Check if the Chemist already exists
$stmt = $conn->prepare("SELECT Chemist_ID, Password FROM CHEMIST WHERE Username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User exists -> Attempt Login
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['Password'])) {
        echo json_encode([
            "status" => "success", 
            "action" => "login",
            // Matches App Inventor's lowercase 'chemist_id' lookups perfectly
            "chemist_id" => intval($row['Chemist_ID']), 
            "username" => $username
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Incorrect password"]);
    }
} else {
    // User does not exist -> Register Account automatically
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    $insert_stmt = $conn->prepare("INSERT INTO CHEMIST (Username, Password) VALUES (?, ?)");
    $insert_stmt->bind_param("ss", $username, $hashed_password);
    
    if ($insert_stmt->execute()) {
        $new_id = $conn->insert_id;
        
        // Initialize their starting record in progress_metrics for Chapter 1, Level 1
        $init_stmt = $conn->prepare("INSERT INTO progress_metrics (Chemist_ID, Chapter_Number, Level_Number, Is_Completed, High_Score) VALUES (?, 1, 1, 0, 0)");
        $init_stmt->bind_param("i", $new_id);
        $init_stmt->execute();
        
        echo json_encode([
            "status" => "success", 
            "action" => "registered",
            // Matches App Inventor's lowercase 'chemist_id' lookups perfectly
            "chemist_id" => intval($new_id),
            "username" => $username
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed"]);
    }
}

$conn->close();
?>
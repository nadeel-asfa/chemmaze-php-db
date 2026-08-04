<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "chemmaze_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// 1. Retrieve the parameters properly posted from App Inventor
$chemist_id     = isset($_POST['chemist_id']) ? intval($_POST['chemist_id']) : 0;
$chapter_number = isset($_POST['chapter_number']) ? intval($_POST['chapter_number']) : 0;
$level_number   = isset($_POST['level_number']) ? intval($_POST['level_number']) : 0;
$score          = isset($_POST['score']) ? intval($_POST['score']) : 0;

if ($chemist_id === 0 || $chapter_number === 0 || $level_number === 0) {
    echo json_encode(["status" => "error", "message" => "Missing required POST parameters"]);
    exit;
}

// 2. Perform a smart atomic upsert operation
// (Keeps high score updated cleanly and adds separate level rows flawlessly!)
$sql = "INSERT INTO progress_metrics (Chemist_ID, Chapter_Number, Level_Number, Is_Completed, High_Score) 
        VALUES (?, ?, ?, 1, ?)
        ON DUPLICATE KEY UPDATE 
            High_Score = GREATEST(High_Score, VALUES(High_Score)),
            Is_Completed = 1";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("iiii", $chemist_id, $chapter_number, $level_number, $score);
    $stmt->execute();
    echo json_encode(["status" => "success", "message" => "Progress synchronized successfully"]);
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "SQL preparation failed"]);
}

$conn->close();
?>
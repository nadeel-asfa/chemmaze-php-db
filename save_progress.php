<?php
header('Content-Type: application/json');

$host     = "localhost";
$username = "root"; 
$password = ""; 
$dbname   = "chemmaze_db"; 

error_reporting(0);
ini_set('display_errors', 0);

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

$chemist_id     = isset($_POST['chemist_id']) ? intval($_POST['chemist_id']) : 0;
$chapter_number = isset($_POST['chapter_number']) ? intval($_POST['chapter_number']) : 0;
$level_number   = isset($_POST['level_number']) ? intval($_POST['level_number']) : 0;
$score          = isset($_POST['score']) ? intval($_POST['score']) : 0;

if ($chemist_id > 0 && $chapter_number > 0 && $level_number > 0) {
    // Inserts a clean row if it's their first time passing, updates high score if replaying!
    $sql = "INSERT INTO progress_metrics (Chemist_ID, Chapter_Number, Level_Number, Is_Completed, High_Score)
            VALUES (?, ?, ?, 1, ?)
            ON DUPLICATE KEY UPDATE 
                High_Score = GREATEST(High_Score, VALUES(High_Score)),
                Is_Completed = 1";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("iiii", $chemist_id, $chapter_number, $level_number, $score);
        $stmt->execute();
        echo json_encode(["status" => "success", "message" => "Progress saved successfully"]);
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "SQL preparation failed"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
}

$conn->close();
?>
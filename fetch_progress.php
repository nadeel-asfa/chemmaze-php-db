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
    die(json_encode([
        "status"      => "error",
        "total_score" => "0 PTS",
        "chapters"    => []
    ]));
}

$chemist_id = isset($_POST['chemist_id']) ? intval($_POST['chemist_id']) : 0;

// 1. Calculate user's dynamic global score total cleanly
$score_sql = "SELECT SUM(High_Score) as total_score FROM progress_metrics WHERE Chemist_ID = ? AND Chapter_Number > 0";
$score_stmt = $conn->prepare($score_sql);
$total_score = 0;

if ($score_stmt) {
    $score_stmt->bind_param("i", $chemist_id);
    $score_stmt->execute();
    $score_result = $score_stmt->get_result();
    if ($score_row = $score_result->fetch_assoc()) {
        $total_score = $score_row['total_score'] ? (int)$score_row['total_score'] : 0;
    }
    $score_stmt->close();
}

// 2. Fetch chapter titles and safely check for existing user completions
$sql = "SELECT p.Chapter_Number, p.Chemical_Group_Name,
               COUNT(DISTINCT p.Puzzle_ID) as total_levels,
               IFNULL(COUNT(DISTINCT pm.Level_Number), 0) as completed_levels
        FROM periodic_puzzles p
        LEFT JOIN progress_metrics pm 
            ON p.Chapter_Number = pm.Chapter_Number 
            AND p.Level_Number = pm.Level_Number
            AND pm.Is_Completed = 1
            AND pm.Chemist_ID = ?
        GROUP BY p.Chapter_Number, p.Chemical_Group_Name
        ORDER BY p.Chapter_Number ASC";

$stmt = $conn->prepare($sql);
$chapters_list = array();

if ($stmt) {
    $stmt->bind_param("i", $chemist_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while($row = $result->fetch_assoc()) {
        $completed = intval($row['completed_levels']);
        
        // Dynamic Rule Update: Marked COMPLETED if they have finished at least 1 level
        if ($completed > 0) {
            $status_text = "COMPLETED";
        } else {
            $status_text = "IN PROGRESS";
        }
        
        // Build a flat string array item matching Screen4 expectations perfectly
        $chapters_list[] = "Chapter " . $row['Chapter_Number'] . ": " . $row['Chemical_Group_Name'] . " [" . $status_text . "]";
    }
    $stmt->close();
}

// 3. Return the payload cleanly formatted for dictionary lookup elements binding
echo json_encode([
    "status"      => "success",
    "total_score" => number_format($total_score) . " PTS",
    "chapters"    => $chapters_list
]);

$conn->close();
?>
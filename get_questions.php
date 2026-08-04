<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "chemmaze_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get parameters sent from App Inventor
// NOTE: We treat puzzle_id sent from Screen2 as the "Chapter Number" selected
$chapter_number = isset($_GET['puzzle_id']) ? intval($_GET['puzzle_id']) : 0;
$chemist_id = isset($_GET['chemist_id']) ? intval($_GET['chemist_id']) : 0;
$word_index = isset($_GET['word_index']) ? intval($_GET['word_index']) : 1; 

if ($chapter_number === 0) {
    echo json_encode(["error" => "Missing puzzle_id (Chapter Number)"]);
    exit;
}

// Calculate SQL Offset (Word 1 = Offset 0, Word 2 = Offset 1, etc.)
$offset = max(0, $word_index - 1);

// Fetch the specific word slot out of the 5 words for this chapter
$sql = "SELECT p.Target_Element, p.Element_Clue, p.Chapter_Number, p.Level_Number, p.Base_Points,
               IFNULL(pm.High_Score, 0) as High_Score
        FROM periodic_puzzles p
        LEFT JOIN progress_metrics pm ON p.Chapter_Number = pm.Chapter_Number 
            AND p.Level_Number = pm.Level_Number 
            AND pm.Chemist_ID = ?
        WHERE p.Chapter_Number = ?
        ORDER BY p.Puzzle_ID ASC
        LIMIT 1 OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $chemist_id, $chapter_number, $offset);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Word index " . $word_index . " not found for this chapter"]);
}

$stmt->close();
$conn->close();
?>
<?php
header('Content-Type: application/json');

$host     = "localhost";
$username = "root"; 
$password = ""; 
$dbname   = "chemmaze_db"; 

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "rankings" => []]));
}

// Get the logged-in chemist ID securely sent by the app POST body
$current_chemist_id = isset($_POST['chemist_id']) ? intval($_POST['chemist_id']) : 0;

// 1. Calculate ALL real player points to determine exact placement rankings
// FIX: Added ", Chemist_ID ASC" to guarantee identical tie-breaking order
$all_scores_sql = "SELECT Chemist_ID AS chemist_id, SUM(High_Score) as total_points 
                   FROM progress_metrics 
                   WHERE Chapter_Number > 0 
                   GROUP BY Chemist_ID 
                   ORDER BY total_points DESC, Chemist_ID ASC";
$all_results = $conn->query($all_scores_sql);

$my_rank = "N/A";
$my_total_score = 0;
$rank_counter = 1;

while($row = $all_results->fetch_assoc()) {
    if (intval($row['chemist_id']) === $current_chemist_id) {
        $my_rank = $rank_counter;
        $my_total_score = $row['total_points'];
    }
    $rank_counter++;
}

// 2. Build the top 10 display ranking items formatted specifically for your UI list
// FIX: Added ", c.Chemist_ID ASC" to guarantee identical tie-breaking order
$top10_sql = "SELECT c.Username, SUM(pm.High_Score) as total_points 
              FROM progress_metrics pm
              JOIN CHEMIST c ON pm.Chemist_ID = c.Chemist_ID
              WHERE pm.Chapter_Number > 0
              GROUP BY c.Chemist_ID
              ORDER BY total_points DESC, c.Chemist_ID ASC 
              LIMIT 10";

$top10_result = $conn->query($top10_sql);
$rankings = array();
$rank = 1;

while($row = $top10_result->fetch_assoc()) {
    $rankings[] = "Rank " . $rank . ": " . $row['Username'] . " — " . number_format($row['total_points']) . " points";
    $rank++;
}

// 3. Return payload back to App Inventor dictionary reader
echo json_encode([
    "status" => "success",
    "my_rank" => $my_rank,
    "my_score" => number_format($my_total_score) . " PTS",
    "rankings" => $rankings
]);

$conn->close();
?>
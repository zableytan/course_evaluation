<?php
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'comments' => []];

if (isset($_GET['area']) && isset($_GET['section'])) {
    $area_key = $_GET['area'];
    $section_index = (int)$_GET['section'];

    // Define the areas and their corresponding tables and comment columns
    $areas = [
        'area1' => [
            'table' => 'course_evaluation_responses',
            'comment_column' => 'comments_section'
        ],
        // Add other areas as needed
    ];

    if (isset($areas[$area_key])) {
        $table_name = $areas[$area_key]['table'];
        $comment_column_prefix = $areas[$area_key]['comment_column'];
        $comment_column = $comment_column_prefix . $section_index;

        // Prepare and execute the query to fetch comments for the specific section
        $sql = "SELECT `{$comment_column}` FROM `{$table_name}` WHERE `{$comment_column}` IS NOT NULL AND `{$comment_column}` != ''";
        $result = $conn->query($sql);

        if ($result) {
            $comments = [];
            while ($row = $result->fetch_assoc()) {
                $comments[] = htmlspecialchars($row[$comment_column]);
            }
            $response['success'] = true;
            $response['comments'] = $comments;
        } else {
            $response['error'] = $conn->error;
        }
    } else {
        $response['error'] = 'Invalid area key.';
    }
} else {
    $response['error'] = 'Missing area or section parameter.';
}

echo json_encode($response);

$conn->close();
?>
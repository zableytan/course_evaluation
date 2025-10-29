<?php
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'comments' => []];

if (isset($_GET['section'])) {
    $section_index = (int)$_GET['section'];
    $program = isset($_GET['program']) ? $_GET['program'] : null;

    // Define the table and comment column prefix directly
    $table_name = 'course_evaluation_responses';
    $comment_column_prefix = 'comments_section';
    $comment_column = $comment_column_prefix . $section_index;

    // Prepare and execute the query to fetch comments for the specific section
    $sql = "SELECT `{$comment_column}` FROM `{$table_name}` WHERE `{$comment_column}` IS NOT NULL AND `{$comment_column}` != ''";

    if ($program) {
        $sql .= " AND program = '" . $conn->real_escape_string($program) . "'";
    }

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
    $response['error'] = 'Missing section parameter.';
}

echo json_encode($response);

$conn->close();
?>
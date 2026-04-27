<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['selected_program'] = $_POST['program'] ?? null;
    $_SESSION['user_role'] = $_POST['role'] ?? null;
    // For user_id, you might have a more sophisticated way to get it (e.g., from a login session)
    // For now, let's assume it's also passed or generated here.
    // For demonstration, let's set a dummy user_id or pass it from the client if available.
    $_SESSION['user_id'] = $_POST['user_id'] ?? 'dummy_user'; // Replace with actual user ID logic

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
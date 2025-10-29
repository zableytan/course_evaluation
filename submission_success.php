<?php
session_start();

$session_key = 'survey_submitted_area1';
if (!isset($_SESSION[$session_key]) || $_SESSION[$session_key] !== true) {
    // If the session flag is not set, redirect them back to the survey page
    header("Location: survey1.php");
    exit();
}

// Clear the session flag after displaying the success message to allow re-submission if needed
unset($_SESSION[$session_key]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Submitted</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h2 {
            color: #2d3a4a;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        p {
            color: #5a6a7a;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(90deg, #186098 60%, #124C7A 100%);
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .button:hover {
            background: linear-gradient(90deg, #124C7A 60%, #186098 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thank You!</h2>
        <p>Your survey has been submitted successfully. We appreciate your feedback.</p>
        <a href="survey_completed.php" class="button">Exit</a>
    </div>
</body>
</html>
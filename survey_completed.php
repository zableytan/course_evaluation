<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Completed</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Survey Completed!</h2>
        <p>You have successfully completed the survey. Thank you for your participation.</p>
    </div>
</body>
</html>
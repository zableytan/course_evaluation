<?php
session_start();
include 'config/db.php'; // Include the database connection file

$programs = [];
$sql = "SELECT program_name FROM programs ORDER BY program_name ASC"; // Assuming a 'programs' table with 'program_name' column
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $programs[] = $row['program_name'];
    }
}

// Update program names for display
foreach ($programs as &$program) {
    if ($program === 'dentistry') {
        $program = 'Doctor of Dental Medicine';
    } elseif ($program === 'medicine department') {
        $program = 'Doctor of Medicine';
    }
}
unset($program); // Break the reference with the last element

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Program</title>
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
            padding: 30px 40px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        h2 {
            color: #2d3a4a;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #3b4a5a;
            font-weight: 500;
        }
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #c3d2f7;
            border-radius: 8px;
            font-size: 1rem;
            color: #2d3a4a;
            background-color: #e3eafc;
            appearance: none; /* Remove default arrow */
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url(':image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23186098%22%20d%3D%22M287%2C114.7L159.2%2C242.5c-3.2%2C3.2-8.3%2C3.2-11.6%2C0L5.4%2C114.7c-3.2-3.2-3.2-8.3%2C0-11.6l10.3-10.3c3.2-3.2%2C8.3-3.2%2C11.6%2C0l120.7%2C120.7l120.7-120.7c3.2-3.2%2C8.3-3.2%2C11.6%2C0l10.3%2C10.3C290.2%2C106.4%2C290.2%2C111.5%2C287%2C114.7z%22%2F%3E%3C%2Fsvg%3E');
            background-repeat: no-repeat;
            background-position: right 15px top 50%;
            background-size: 0.6em auto;
            cursor: pointer;
        }
        select:focus {
            border-color: #186098;
            outline: none;
            box-shadow: 0 0 0 3px rgba(24, 96, 152, 0.25);
        }
        button {
            background: linear-gradient(90deg, #186098 60%, #124C7A 100%);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            box-shadow: 0 2px 8px rgba(80,120,200,0.08);
            transition: background 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #124C7A 60%, #186098 100%);
        }
        .logo {
            max-width: 150px; /* Adjust as needed */
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="DMSF_Logo.png" alt="Logo" class="logo">
        <h2>COURSE EVALUATION</h2>
        <div class="info-box" style="background-color: #e0f7fa; border-left: 5px solid #00bcd4; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: left;">
            <p style="margin: 0; font-size: 1.1em; color: #006064; font-weight: 600;">Dear Student,</p>
            <p style="margin: 10px 0 0; font-size: 0.95em; color: #00796b;">Davao Medical School Foundation is pilot testing new evaluation forms to improve teaching and course delivery. Please evaluate your courses and provide feedback on the form's clarity and usability in the comments section.</p>
            <p style="margin: 10px 0 0; font-size: 0.95em; color: #00796b;">Your confidential responses are valuable for quality improvement. Thank you for your contribution.</p>
            <p style="margin: 10px 0 0; font-size: 0.95em; color: #00796b;">Sincerely,<br>Accreditation and Quality Assurance Office</p>
        </div>
        <button type="button" id="nextButton">Next</button>

        <div id="programSelection" style="display: none;">
            <h2>Select Your Program</h2>
            <div class="form-group">
                <label for="program">Program:</label>
                <select name="program" id="program" required>
                    <option value="">--Please select a program--</option>
                    <?php foreach ($programs as $program): ?>
                        <option value="<?php echo htmlspecialchars($program); ?>"><?php echo htmlspecialchars($program); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" id="role" required>
                    <option value="">--Please select your role--</option>
                    <option value="Student">Student</option>
                    <option value="Part-Time Faculty">Part-Time Faculty</option>
                    <option value="Full-Time Faculty">Full-Time Faculty</option>
                </select>
            </div>
            <button type="button" id="startSurveyButton">Start Survey</button>
        </div>
    </div>
    <script>
        document.getElementById('nextButton').addEventListener('click', function() {
            document.getElementById('programSelection').style.display = 'block';
            this.style.display = 'none'; // Hide the next button
        });

        document.getElementById('startSurveyButton').addEventListener('click', function() {
            const program = document.getElementById('program').value;
            const role = document.getElementById('role').value;
            const userId = 'user_' + Math.random().toString(36).substring(2, 15); // Generate a dummy user ID

            if (program && role) {
                fetch('set_session_variables.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `program=${encodeURIComponent(program)}&role=${encodeURIComponent(role)}&user_id=${encodeURIComponent(userId)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = `survey1.php`;
                    } else {
                        alert('Failed to set session variables. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            } else {
                alert('Please select both a program and a role.');
            }
        });
    </script>
</body>
</html>
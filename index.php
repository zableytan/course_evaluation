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
        <h2>Select Your Program</h2>
        <form action="survey1.php" method="get">
            <div class="form-group">
                <label for="program">Program:</label>
                <select name="program" id="program" required>
                    <option value="">--Please select a program--</option>
                    <option value="BS Biology">BS Biology</option>
                    <option value="BS Midwifery">BS Midwifery</option>
                    <option value="BS Nursing">BS Nursing</option>
                    <option value="Dentistry">Dentistry</option>
                    <option value="Medicine Department">Medicine Department</option>
                </select>
            </div>
            <button type="submit">Start Survey</button>
        </form>
    </div>
</body>
</html>
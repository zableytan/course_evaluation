<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/areas.php';

$selected_program = isset($_GET['program']) ? $_GET['program'] : '';
$selected_role = isset($_GET['role']) ? $_GET['role'] : '';

// Calculate averages for ALL areas
$all_areas_summary = [];
$institutional_sum = 0;
$institutional_count = 0;
$total_responses_all = 0;

foreach ($areas as $key => $a) {
    $table = $a['table'];
    
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($table_check->num_rows == 0) continue;

    $q_count = count($a['questions']);
    $sql = "SELECT COUNT(*) as cnt";
    for ($i = 1; $i <= $q_count; $i++) {
        $sql .= ", AVG(q$i) as avg_q$i";
    }
    $sql .= " FROM $table";
    
    $where = [];
    if (!empty($selected_program)) $where[] = "program = '" . $conn->real_escape_string($selected_program) . "'";
    if (!empty($selected_role)) $where[] = "role = '" . $conn->real_escape_string($selected_role) . "'";
    if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
    
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        $area_sum = 0;
        $area_count = 0;
        for ($i = 1; $i <= $q_count; $i++) {
            if (!is_null($row["avg_q$i"])) {
                $area_sum += $row["avg_q$i"];
                $area_count++;
            }
        }
        $avg = $area_count > 0 ? round($area_sum / $area_count, 2) : 0;
        if ($avg > 0) {
            $all_areas_summary[] = [
                'name' => $a['name'],
                'avg' => $avg,
                'responses' => $row['cnt']
            ];
            $institutional_sum += $avg;
            $institutional_count++;
            $total_responses_all += $row['cnt'];
        }
    }
}

$institutional_avg = $institutional_count > 0 ? round($institutional_sum / $institutional_count, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summarized Executive Report - Course Evaluation</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --warning: #f6c23e;
            --dark: #2c3e50;
            --light: #f8f9fc;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 40px;
            color: var(--dark);
            transition: all 0.3s;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .report-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 50px;
            margin-bottom: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 2.5rem;
            margin: 0;
            color: var(--dark);
            font-weight: 700;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 50px;
        }

        .kpi-card {
            background: var(--light);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            border-bottom: 5px solid var(--primary);
        }

        .kpi-card.success { border-bottom-color: var(--success); }
        .kpi-card.warning { border-bottom-color: var(--warning); }

        .kpi-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .kpi-value {
            font-size: 3rem;
            font-weight: 700;
            color: var(--dark);
        }

        .chart-section {
            margin-top: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .chart-box {
            width: 100%;
            max-width: 800px;
            margin-bottom: 50px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .summary-table th {
            text-align: left;
            padding: 15px;
            background: var(--light);
            color: var(--dark);
            font-weight: 600;
            border-bottom: 2px solid #eee;
        }

        .summary-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-success { background: #d1f7e9; color: #157347; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }

        .actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn:hover { transform: translateY(-2px); }
        .btn-print { background: var(--dark); color: white; }
        .btn-back { background: white; color: var(--dark); border: 1px solid #ddd; }

        @media print {
            .actions { display: none; }
            body { background: white; padding: 0; }
            .report-card { box-shadow: none; padding: 20px; }
        }

        /* Presentation Mode */
        body.presenting {
            background: #1a1a1a;
            color: white;
            padding: 20px;
        }
        body.presenting .report-card {
            background: #2d2d2d;
            color: white;
        }
        body.presenting .header h1, 
        body.presenting .kpi-value,
        body.presenting .summary-table td,
        body.presenting .summary-table th {
            color: white;
        }
        body.presenting .kpi-card {
            background: #3d3d3d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="report-card">
            <div class="header">
                <h1>Institutional Performance Summary</h1>
                <p>Course Evaluation Results Overview | <?= !empty($selected_program) ? htmlspecialchars($selected_program) : 'All Programs' ?> | <?= !empty($selected_role) ? htmlspecialchars($selected_role) : 'All Roles' ?></p>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card success">
                    <div class="kpi-label">Institutional Average</div>
                    <div class="kpi-value"><?= $institutional_avg ?></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Total Responses</div>
                    <div class="kpi-value"><?= $total_responses_all ?></div>
                </div>
                <div class="kpi-card <?= $institutional_avg >= 4 ? 'success' : 'warning' ?>">
                    <div class="kpi-label">Performance Rating</div>
                    <div class="kpi-value" style="font-size: 2rem; margin-top: 15px;">
                        <?php
                        if($institutional_avg >= 4.5) echo "Excellent";
                        elseif($institutional_avg >= 4) echo "Very Good";
                        elseif($institutional_avg >= 3) echo "Satisfactory";
                        else echo "Needs Improvement";
                        ?>
                    </div>
                </div>
            </div>

            <div class="chart-section">
                <div class="chart-box">
                    <canvas id="radarChart"></canvas>
                </div>

                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Evaluation Area</th>
                            <th>Average Score</th>
                            <th>Responses</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($all_areas_summary as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><strong><?= $s['avg'] ?></strong></td>
                            <td><?= $s['responses'] ?></td>
                            <td>
                                <?php if($s['avg'] >= 4.5): ?>
                                    <span class="badge badge-success">Top Tier</span>
                                <?php elseif($s['avg'] < 3.5): ?>
                                    <span class="badge badge-danger">Priority Fix</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">On Track</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="actions">
        <button onclick="togglePresentation()" class="btn btn-back" id="presentBtn">Presentation Mode</button>
        <button onclick="window.print()" class="btn btn-print">Print / Save PDF</button>
        <a href="results.php?program=<?= urlencode($selected_program) ?>&role=<?= urlencode($selected_role) ?>" class="btn btn-back">Exit Report</a>
    </div>

    <script>
        function togglePresentation() {
            document.body.classList.toggle('presenting');
            const btn = document.getElementById('presentBtn');
            btn.innerText = document.body.classList.contains('presenting') ? 'Exit Presentation' : 'Presentation Mode';
            
            // Re-render chart with white text if in presentation mode
            renderChart(document.body.classList.contains('presenting') ? 'white' : '#2c3e50');
        }

        let myChart;
        function renderChart(textColor) {
            if(myChart) myChart.destroy();
            const ctx = document.getElementById('radarChart').getContext('2d');
            myChart = new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: <?= json_encode(array_map(function($s) { return $s['name']; }, $all_areas_summary)) ?>,
                    datasets: [{
                        label: 'Institutional Performance',
                        data: <?= json_encode(array_map(function($s) { return $s['avg']; }, $all_areas_summary)) ?>,
                        backgroundColor: 'rgba(78, 115, 223, 0.2)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 3
                    }]
                },
                options: {
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 5,
                            ticks: { display: false },
                            grid: { color: textColor === 'white' ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)' },
                            pointLabels: {
                                color: textColor,
                                font: { size: 14, weight: 'bold' }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        renderChart('#2c3e50');
    </script>
</body>
</html>

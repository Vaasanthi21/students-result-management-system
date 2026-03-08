<?php
require_once '../includes/auth.php';
requireRole('student');

$user = getUser();
$myResults = getResults($_SESSION['user_id']);
$sgpa = calculateSGPA($_SESSION['user_id']);
$token = isset($_GET['token']) ? $_GET['token'] : $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - <?php echo APP_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { font-size: 20px; }
        .header .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .header a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .card-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        .card-header h2 {
            font-size: 18px;
            color: #333;
        }
        .card-body {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
        }
        .grade { font-weight: bold; }
        .grade-A\+ { color: #28a745; }
        .grade-A { color: #20c997; }
        .grade-B\+ { color: #17a2b8; }
        .grade-B { color: #6f42c1; }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-pass {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo APP_NAME; ?></h1>
        <div class="user-info">
            <span>Welcome, <?php echo $user['name']; ?></span>
            <a href="<?php echo BASE_PATH; ?>logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3>Current SGPA</h3>
                <div class="value"><?php echo $sgpa; ?></div>
            </div>
            <div class="stat-card">
                <h3>Courses</h3>
                <div class="value"><?php echo count($myResults); ?></div>
            </div>
            <div class="stat-card">
                <h3>Roll Number</h3>
                <div class="value" style="font-size: 20px;"><?php echo $user['roll']; ?></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>My Results - Semester <?php echo $user['semester']; ?></h2>
            </div>
            <div class="card-body">
                <?php if (empty($myResults)): ?>
                    <p>No results available yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Internal</th>
                                <th>External</th>
                                <th>Total</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myResults as $r): ?>
                            <tr>
                                <td><?php echo $r['course']; ?></td>
                                <td><?php echo $r['name']; ?></td>
                                <td><?php echo $r['credits']; ?></td>
                                <td><?php echo $r['internal']; ?></td>
                                <td><?php echo $r['external']; ?></td>
                                <td><?php echo $r['total']; ?></td>
                                <td class="grade grade-<?php echo str_replace('+', '\\+', $r['grade']); ?>"><?php echo $r['grade']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

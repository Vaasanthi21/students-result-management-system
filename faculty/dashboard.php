<?php
require_once '../includes/auth.php';
requireRole('faculty');

$students = getAllStudents();
$token = isset($_GET['token']) ? $_GET['token'] : $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - <?php echo APP_NAME; ?></title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-header h2 {
            font-size: 18px;
            color: #333;
        }
        .btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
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
        .actions a {
            color: #667eea;
            text-decoration: none;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo APP_NAME; ?> - Faculty Portal</h1>
        <div class="user-info">
            <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
            <a href="<?php echo BASE_PATH; ?>logout.php">Logout</a>
            <span style="font-size:12px;opacity:0.7;">(Token: <?php echo substr($token, 0, 6); ?>...)</span>
        </div>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3>Total Students</h3>
                <div class="value"><?php echo count($students); ?></div>
            </div>
            <div class="stat-card">
                <h3>Upload Results</h3>
                <div class="value" style="font-size: 16px; margin-top: 10px;">
                    <a href="<?php echo BASE_PATH; ?>faculty/upload.php?token=<?php echo $token; ?>" class="btn">Upload CSV</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>All Students</h2>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Roll Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Semester</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?php echo $s['roll']; ?></td>
                            <td><?php echo $s['name']; ?></td>
                            <td><?php echo $s['email']; ?></td>
                            <td><?php echo $s['semester']; ?></td>
                            <td class="actions">
                                <a href="<?php echo BASE_PATH; ?>faculty/view-results.php?id=<?php echo $s['userid']; ?>&token=<?php echo $token; ?>">View Results</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

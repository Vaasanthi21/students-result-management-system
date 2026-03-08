<?php
require_once '../includes/auth.php';
requireRole('faculty');

$studentId = $_GET['id'] ?? '';
$studentResults = getResults($studentId);
$studentInfo = null;

// Find student info
$allStudents = getAllStudents();
foreach ($allStudents as $s) {
    if ($s['userid'] === $studentId) {
        $studentInfo = $s;
        break;
    }
}

$sgpa = calculateSGPA($studentId);
$token = isset($_GET['token']) ? $_GET['token'] : $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - <?php echo APP_NAME; ?></title>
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
        .header a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .student-info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .student-info h2 {
            color: #333;
            margin-bottom: 15px;
        }
        .student-info p {
            color: #666;
            margin: 5px 0;
        }
        .sgpa-box {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            margin-top: 15px;
        }
        .sgpa-box .label {
            font-size: 12px;
            text-transform: uppercase;
        }
        .sgpa-box .value {
            font-size: 36px;
            font-weight: bold;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo APP_NAME; ?> - Student Results</h1>
        <a href="<?php echo BASE_PATH; ?>faculty/dashboard.php?token=<?php echo $token; ?>">Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if ($studentInfo): ?>
        <div class="student-info">
            <h2><?php echo $studentInfo['name']; ?></h2>
            <p><strong>Roll Number:</strong> <?php echo $studentInfo['roll']; ?></p>
            <p><strong>Email:</strong> <?php echo $studentInfo['email']; ?></p>
            <p><strong>Semester:</strong> <?php echo $studentInfo['semester']; ?></p>
            
            <div class="sgpa-box">
                <div class="label">Current SGPA</div>
                <div class="value"><?php echo $sgpa; ?></div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h2>Academic Results</h2>
            </div>
            <div class="card-body">
                <?php if (empty($studentResults)): ?>
                    <div class="no-results">No results available for this student.</div>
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
                            <?php foreach ($studentResults as $r): ?>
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
        <?php else: ?>
        <div class="student-info">
            <h2>Student Not Found</h2>
            <p>The requested student could not be found.</p>
            <a href="<?php echo BASE_PATH; ?>faculty/dashboard.php?token=<?php echo $token; ?>">Back to Dashboard</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>

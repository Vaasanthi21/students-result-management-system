<?php
require_once '../includes/auth.php';
requireRole('faculty');

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv'])) {
    $file = $_FILES['csv'];
    if ($file['type'] === 'text/csv' || $file['type'] === 'application/vnd.ms-excel') {
        $message = 'Results uploaded successfully! (Demo mode - no actual file processing)';
    } else {
        $message = 'Please upload a valid CSV file.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Results - <?php echo APP_NAME; ?></title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        .form-group input[type="file"] {
            padding: 10px;
            border: 2px dashed #ddd;
            border-radius: 5px;
            width: 100%;
        }
        .btn {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background: #5568d3;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .template {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .template h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .template code {
            background: #f8f9fa;
            padding: 15px;
            display: block;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo APP_NAME; ?> - Upload Results</h1>
        <a href="<?php echo BASE_PATH; ?>faculty/dashboard.php">Back to Dashboard</a>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Bulk Upload Results</h2>
            
            <?php if ($message): ?>
                <div class="success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Select CSV File</label>
                    <input type="file" name="csv" accept=".csv" required>
                </div>
                <button type="submit" class="btn">Upload Results</button>
            </form>
            
            <div class="template">
                <h3>CSV Template Format:</h3>
                <code>
student_id,course_code,course_name,credits,internal,external<br>
STU001,CS101,Introduction to Programming,4,25,65<br>
STU002,CS101,Introduction to Programming,4,22,58
                </code>
            </div>
        </div>
    </div>
</body>
</html>

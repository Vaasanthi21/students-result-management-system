<?php
require_once 'config.php';

// Demo users
$users = [
    'FAC001' => ['id' => 1, 'password' => 'password', 'name' => 'Dr. John Smith', 'role' => 'faculty', 'email' => 'faculty@university.edu'],
    'STU001' => ['id' => 2, 'password' => 'password', 'name' => 'Alice Johnson', 'role' => 'student', 'email' => 'alice@university.edu', 'roll' => 'R2024001', 'semester' => 1],
    'STU002' => ['id' => 3, 'password' => 'password', 'name' => 'Bob Williams', 'role' => 'student', 'email' => 'bob@university.edu', 'roll' => 'R2024002', 'semester' => 1],
    'STU003' => ['id' => 4, 'password' => 'password', 'name' => 'Charlie Brown', 'role' => 'student', 'email' => 'charlie@university.edu', 'roll' => 'R2024003', 'semester' => 1],
];

// Demo results
$results = [
    'STU001' => [
        ['course' => 'CS101', 'name' => 'Introduction to Programming', 'credits' => 4, 'internal' => 25, 'external' => 65, 'total' => 90, 'grade' => 'A+'],
        ['course' => 'MA101', 'name' => 'Mathematics I', 'credits' => 4, 'internal' => 28, 'external' => 62, 'total' => 90, 'grade' => 'A+'],
        ['course' => 'PH101', 'name' => 'Physics I', 'credits' => 3, 'internal' => 22, 'external' => 55, 'total' => 77, 'grade' => 'B+'],
    ],
    'STU002' => [
        ['course' => 'CS101', 'name' => 'Introduction to Programming', 'credits' => 4, 'internal' => 22, 'external' => 58, 'total' => 80, 'grade' => 'A'],
        ['course' => 'MA101', 'name' => 'Mathematics I', 'credits' => 4, 'internal' => 25, 'external' => 55, 'total' => 80, 'grade' => 'A'],
    ],
    'STU003' => [
        ['course' => 'CS101', 'name' => 'Introduction to Programming', 'credits' => 4, 'internal' => 30, 'external' => 68, 'total' => 98, 'grade' => 'A+'],
    ],
];

function login($userid, $password) {
    global $users;
    
    if (isset($users[$userid]) && $users[$userid]['password'] === $password) {
        $_SESSION['user_id'] = $userid;
        $_SESSION['user_name'] = $users[$userid]['name'];
        $_SESSION['user_role'] = $users[$userid]['role'];
        $_SESSION['logged_in'] = true;
        return true;
    }
    return false;
}

function isLoggedIn() {
    // Check session
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        return true;
    }
    // Also check URL token for preview browser compatibility
    if (isset($_GET['token'])) {
        global $users;
        $token = $_GET['token'];
        if (isset($users[$token])) {
            $_SESSION['user_id'] = $token;
            $_SESSION['user_name'] = $users[$token]['name'];
            $_SESSION['user_role'] = $users[$token]['role'];
            $_SESSION['logged_in'] = true;
            return true;
        }
    }
    return false;
}

function getUser() {
    if (!isLoggedIn()) return null;
    global $users;
    return $users[$_SESSION['user_id']] ?? null;
}

function logout() {
    session_destroy();
    $_SESSION = [];
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_PATH . 'index.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['user_role'] !== $role) {
        header('Location: ' . BASE_PATH . 'index.php');
        exit;
    }
}

function getResults($studentId) {
    global $results;
    return $results[$studentId] ?? [];
}

function getAllStudents() {
    global $users;
    $students = [];
    foreach ($users as $id => $user) {
        if ($user['role'] === 'student') {
            $students[] = array_merge(['userid' => $id], $user);
        }
    }
    return $students;
}

function calculateSGPA($studentId) {
    $results = getResults($studentId);
    if (empty($results)) return 0;
    
    $totalCredits = 0;
    $totalPoints = 0;
    $gradePoints = ['A+' => 10, 'A' => 9, 'B+' => 8, 'B' => 7, 'C' => 6, 'D' => 5, 'F' => 0];
    
    foreach ($results as $r) {
        $totalCredits += $r['credits'];
        $totalPoints += $r['credits'] * ($gradePoints[$r['grade']] ?? 0);
    }
    
    return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
}
?>

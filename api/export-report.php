<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_login();

$db = Database::getConnection();

$format = $_GET['format'] ?? 'csv';
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Fetch attendance records
if ($user_role === 'student') {
    $stmt = $db->prepare("SELECT a.date, a.status, a.remarks FROM attendance a WHERE a.user_id = :id ORDER BY a.date DESC");
    $stmt->execute(['id' => $user_id]);
} else {
    $stmt = $db->query("SELECT a.date, u.name as student_name, u.registration_number, c.name as class_name, a.status, a.remarks FROM attendance a JOIN users u ON a.user_id = u.id LEFT JOIN classes c ON a.class_id = c.id ORDER BY a.date DESC LIMIT 500");
}

$rows = $stmt->fetchAll();

if ($format === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    
    if ($user_role === 'student') {
        fputcsv($output, ['Date', 'Status', 'Remarks']);
        foreach ($rows as $row) {
            fputcsv($output, [$row['date'], strtoupper($row['status']), $row['remarks']]);
        }
    } else {
        fputcsv($output, ['Date', 'Reg Number', 'Student Name', 'Class', 'Status', 'Remarks']);
        foreach ($rows as $row) {
            fputcsv($output, [$row['date'], $row['registration_number'], $row['student_name'], $row['class_name'], strtoupper($row['status']), $row['remarks']]);
        }
    }
    fclose($output);
    exit;
}

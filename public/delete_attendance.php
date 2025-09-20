<?php
require_once __DIR__ . '/../classes/Attendance.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $attendance = new Attendance();
    $attendance->delete($id);
}

header('Location: index.php');
exit;

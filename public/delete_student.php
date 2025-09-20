<?php
require_once __DIR__ . '/../classes/Student.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $studentModel = new Student();
    $studentModel->delete($id);
}

header('Location: index.php');
exit;

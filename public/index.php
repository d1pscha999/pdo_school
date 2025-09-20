<?php
require_once __DIR__ . '/../classes/Student.php';
require_once __DIR__ . '/../classes/Attendance.php';

$studentModel = new Student();
$students = $studentModel->getAll();

$attendanceModel = new Attendance();
$attendances = $attendanceModel->getAll();
?>
<!DOCTYPE html>
<html>
<head><title>CRUD Home</title></head>
<body>
    <h1>Students</h1>
    <a href="add_student.php">Add Student</a>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
        <?php foreach($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['id']) ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td>
                  <a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a> | 
                  <a href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h1>Attendance</h1>
    <a href="add_attendance.php">Add Attendance</a>
    <table border="1">
        <tr><th>ID</th><th>Student</th><th>Date</th><th>Status</th><th>Actions</th></tr>
        <?php foreach($attendances as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['id']) ?></td>
                <td><?= htmlspecialchars($a['student_name']) ?></td>
                <td><?= htmlspecialchars($a['attend_date']) ?></td>
                <td><?= htmlspecialchars($a['status']) ?></td>
                <td>
                  <a href="edit_attendance.php?id=<?= $a['id'] ?>">Edit</a> | 
                  <a href="delete_attendance.php?id=<?= $a['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

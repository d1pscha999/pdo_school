<?php
require_once __DIR__ . '/../classes/Attendance.php';
require_once __DIR__ . '/../classes/Student.php';

$attendance = new Attendance();
$studentModel = new Student();
$students = $studentModel->getAll();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $attend_date = $_POST['attend_date'] ?? '';
    $status = $_POST['status'] ?? 'present';

    if ($student_id && $attend_date) {
        $attendance->create($student_id, $attend_date, $status);
        header('Location: index.php');
        exit;
    } else {
        $message = "Please select student and date.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Attendance</title></head>
<body>
<h2>Add Attendance</h2>

<?php if ($message): ?><p style="color:red;"><?= $message ?></p><?php endif; ?>

<form method="POST">
    <label>Student:</label>
    <select name="student_id">
        <?php foreach ($students as $student): ?>
            <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Date:</label>
    <input type="date" name="attend_date"><br><br>

    <label>Status:</label>
    <select name="status">
        <option value="present">Present</option>
        <option value="absent">Absent</option>
    </select><br><br>

    <button type="submit">Save Attendance</button>
</form>
<a href="index.php">Back</a>
</body>
</html>

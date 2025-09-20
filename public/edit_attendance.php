<?php
require_once __DIR__ . '/../classes/Attendance.php';
require_once __DIR__ . '/../classes/Student.php';

$attendanceModel = new Attendance();
$studentModel = new Student();

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$data = $attendanceModel->getById($id);
$students = $studentModel->getAll();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $attend_date = $_POST['attend_date'] ?? '';
    $status = $_POST['status'] ?? 'present';

    if ($student_id && $attend_date) {
        $attendanceModel->update($id, $student_id, $attend_date, $status);
        header("Location: index.php");
        exit;
    } else {
        $message = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Attendance</title></head>
<body>
<h2>Edit Attendance</h2>

<?php if ($message): ?><p style="color:red;"><?= $message ?></p><?php endif; ?>

<form method="POST">
    <label>Student:</label>
    <select name="student_id">
        <?php foreach ($students as $student): ?>
            <option value="<?= $student['id'] ?>" <?= $student['id'] == $data['student_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($student['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Date:</label>
    <input type="date" name="attend_date" value="<?= $data['attend_date'] ?>"><br><br>

    <label>Status:</label>
    <select name="status">
        <option value="present" <?= $data['status'] == 'present' ? 'selected' : '' ?>>Present</option>
        <option value="absent" <?= $data['status'] == 'absent' ? 'selected' : '' ?>>Absent</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
<a href="index.php">Back</a>
</body>
</html>

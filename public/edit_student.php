<?php
require_once __DIR__ . '/../classes/Student.php';

$studentModel = new Student();
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$studentData = $studentModel->getById($id);
if (!$studentData) {
    echo "Student not found :(";
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    if ($name && $email) {
        $studentModel->update($id, $name, $email);
        header('Location: index.php');
        exit;
    } else {
        $message = 'Please fill both name and email.';
    }
}

?>
<!DOCTYPE html><html><head><title>Edit Student</title></head><body>
    <h1>Edit Student</h1>
    <?php if ($message): ?><p style="color:red;"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST" action="">
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($studentData['name']) ?>" /></label><br />
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($studentData['email']) ?>" /></label><br />
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Back</a>
</body></html>

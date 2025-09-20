<?php
require_once __DIR__ . '/../classes/Student.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    if ($name && $email) {
        $student = new Student();
        $student->create($name, $email);
        header('Location: index.php');
        exit;
    } else {
        $message = 'Please fill both name and email.';
    }
}
?>
<!DOCTYPE html>
<html><head><title>Add Student</title></head><body>
    <h1>Add Student</h1>
    <?php if ($message): ?><p style="color:red;"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST" action="">
        <label>Name: <input type="text" name="name" /></label><br />
        <label>Email: <input type="email" name="email" /></label><br />
        <button type="submit">Add</button>
    </form>
    <a href="index.php">Back</a>
</body></html>

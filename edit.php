<?php
require 'database.php';
$db = (new Database())->connect();

if (!isset($_GET['id'])) {
    die("User ID not provided.");
}

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ID_number = $_POST['ID_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $update = $db->prepare("UPDATE users SET ID_number=?, name=?, email=?, course=? WHERE id=?");
    if ($update->execute([$ID_number, $name, $email, $course, $id])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4 text-warning">✏ Edit Students</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID Number</label>
                <input type="text" name="ID_number" class="form-control" value="<?= htmlspecialchars($user['ID_number']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($user['course']) ?>" required>
            </div>
            <button type="submit" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>
</div>
</body>
</html>

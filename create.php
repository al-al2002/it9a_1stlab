<?php
require 'database.php';
$db = (new Database())->connect();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ID_number = $_POST['ID_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $db->prepare("INSERT INTO users (ID_number, name, email, course) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$ID_number, $name, $email, $course])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error adding user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4 text-success">➕ Add Students</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">ID Number</label>
                <input type="text" name="ID_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>
</div>
</body>
</html>

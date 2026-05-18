<?php
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM fitness_classes WHERE id = $id");
$class = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['class_name'];
    $time = $_POST['schedule_time'];
    $inst = $_POST['instructor'];
    
    $stmt = $conn->prepare("UPDATE fitness_classes SET class_name = ?, schedule_time = ?, instructor = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $time, $inst, $id);
    $stmt->execute();
    
    logActivity($conn, $_SESSION['username'], 'UPDATE', 'fitness_classes', "Updated class ID $id: Title to '$name', Shifted time to '$time', Assigned to $inst");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Class</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card p-4 shadow-sm mx-auto" style="max-width: 500px;">
        <h3>✏️ Modify Class Schedule</h3>
        <form method="POST" class="mt-3">
            <div class="mb-3"><label class="form-label">Class Title</label><input type="text" name="class_name" class="form-control" value="<?= $class['class_name'] ?>" required></div>
            <div class="mb-3"><label class="form-label">Schedule Time</label><input type="text" name="schedule_time" class="form-control" value="<?= $class['schedule_time'] ?>" required></div>
            <div class="mb-3"><label class="form-label">Instructor</label><input type="text" name="instructor" class="form-control" value="<?= $class['instructor'] ?>" required></div>
            <button type="submit" class="btn btn-primary w-100">Apply Changes</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</body>
</html>
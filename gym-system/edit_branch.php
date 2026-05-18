<?php
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM gym_branches WHERE id = $id");
$branch = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['branch_name'];
    $loc = $_POST['location'];
    
    $stmt = $conn->prepare("UPDATE gym_branches SET branch_name = ?, location = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $loc, $id);
    $stmt->execute();
    
    logActivity($conn, $_SESSION['username'], 'UPDATE', 'gym_branches', "Updated branch ID $id: Set name to '$name', location to '$loc'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Branch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container style-form card p-4 shadow-sm mx-auto" style="max-width: 500px;">
        <h3>✏️ Edit Gym Branch</h3>
        <form method="POST" class="mt-3">
            <div class="mb-3"><label class="form-label">Branch Name</label><input type="text" name="branch_name" class="form-control" value="<?= $branch['branch_name'] ?>" required></div>
            <div class="mb-3"><label class="form-label">Location</label><input type="text" name="location" class="form-control" value="<?= $branch['location'] ?>" required></div>
            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</body>
</html>
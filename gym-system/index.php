<?php
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['username'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (isset($_POST['add_branch'])) {
    $name = $_POST['branch_name'];
    $loc = $_POST['location'];
    $stmt = $conn->prepare("INSERT INTO gym_branches (branch_name, location) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $loc);
    $stmt->execute();
    logActivity($conn, $user, 'CREATE', 'gym_branches', "Added branch: $name located at $loc");
    header("Location: index.php");
}

if (isset($_POST['add_class'])) {
    $b_id = $_POST['branch_id'];
    $c_name = $_POST['class_name'];
    $time = $_POST['schedule_time'];
    $inst = $_POST['instructor'];
    $stmt = $conn->prepare("INSERT INTO fitness_classes (branch_id, class_name, schedule_time, instructor) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $b_id, $c_name, $time, $inst);
    $stmt->execute();
    logActivity($conn, $user, 'CREATE', 'fitness_classes', "Added class: $c_name ($time) under Branch ID: $b_id");
    header("Location: index.php");
}

if (isset($_GET['delete_branch'])) {
    $id = $_GET['delete_branch'];
    $stmt = $conn->prepare("DELETE FROM gym_branches WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    logActivity($conn, $user, 'DELETE', 'gym_branches', "Deleted branch ID: $id");
    header("Location: index.php");
}

if (isset($_GET['delete_class'])) {
    $id = $_GET['delete_class'];
    $stmt = $conn->prepare("DELETE FROM fitness_classes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    logActivity($conn, $user, 'DELETE', 'fitness_classes', "Deleted class ID: $id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gym Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🏋️ Gym Core</a>
            <div>
                <a href="logs.php" class="btn btn-outline-warning btn-sm me-2">📋 Activity Logs</a>
                <span class="navbar-text text-white me-3">Welcome, <strong><?= htmlspecialchars($user) ?></strong></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card p-3 mb-4 shadow-sm">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search branches or classes..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary px-4">Search</button>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card p-3 mb-3 shadow-sm">
                    <h5>➕ Add New Gym Branch</h5>
                    <form method="POST">
                        <input type="hidden" name="add_branch" value="1">
                        <div class="mb-2"><input type="text" name="branch_name" class="form-control" placeholder="Branch Name" required></div>
                        <div class="mb-2"><input type="text" name="location" class="form-control" placeholder="Location" required></div>
                        <button type="submit" class="btn btn-success w-100 btn-sm">Save Branch</button>
                    </form>
                </div>

                <div class="card p-3 shadow-sm">
                    <h5>🏢 Gym Branches</h5>
                    <table class="table table-hover table-sm mt-2">
                        <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM gym_branches";
                            if($search) { $sql .= " WHERE branch_name LIKE '%$search%' OR location LIKE '%$search%'"; }
                            $res = $conn->query($sql);
                            while($row = $res->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><strong><?= $row['branch_name'] ?></strong></td>
                                <td><?= $row['location'] ?></td>
                                <td>
                                    <a href="edit_branch.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-link p-0 text-decoration-none">✏️</a> | 
                                    <a href="index.php?delete_branch=<?= $row['id'] ?>" class="btn btn-sm btn-link p-0 text-danger text-decoration-none" onclick="return confirm('Deleting this branch will remove all its classes!')">❌</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card p-3 mb-3 shadow-sm">
                    <h5>➕ Assign Fitness Class</h5>
                    <form method="POST">
                        <input type="hidden" name="add_class" value="1">
                        <div class="mb-2">
                            <select name="branch_id" class="form-select" required>
                                <option value="">Select Target Branch...</option>
                                <?php
                                $branches = $conn->query("SELECT id, branch_name FROM gym_branches");
                                while($b = $branches->fetch_assoc()) { echo "<option value='{$b['id']}'>{$b['branch_name']}</option>"; }
                                ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col"><input type="text" name="class_name" class="form-control" placeholder="Class Name (e.g. Yoga)" required></div>
                            <div class="col"><input type="text" name="schedule_time" class="form-control" placeholder="Time (e.g. 9:00 AM)" required></div>
                        </div>
                        <div class="mb-2"><input type="text" name="instructor" class="form-control" placeholder="Instructor Name" required></div>
                        <button type="submit" class="btn btn-success w-100 btn-sm">Schedule Class</button>
                    </form>
                </div>

                <div class="card p-3 shadow-sm">
                    <h5>📅 Scheduled Classes</h5>
                    <table class="table table-hover table-sm mt-2">
                        <thead><tr><th>Branch</th><th>Class Title</th><th>Schedule</th><th>Instructor</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php
                            $sql = "SELECT fitness_classes.*, gym_branches.branch_name FROM fitness_classes JOIN gym_branches ON fitness_classes.branch_id = gym_branches.id";
                            if($search) { $sql .= " WHERE class_name LIKE '%$search%' OR instructor LIKE '%$search%' OR branch_name LIKE '%$search%'"; }
                            $res = $conn->query($sql);
                            while($row = $res->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-secondary small"><?= $row['branch_name'] ?></td>
                                <td><strong><?= $row['class_name'] ?></strong></td>
                                <td><?= $row['schedule_time'] ?></td>
                                <td><?= $row['instructor'] ?></td>
                                <td>
                                    <a href="edit_class.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-link p-0 text-decoration-none">✏️</a> | 
                                    <a href="index.php?delete_class=<?= $row['id'] ?>" class="btn btn-sm btn-link p-0 text-danger text-decoration-none" onclick="return confirm('Remove this class permanently?')">❌</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
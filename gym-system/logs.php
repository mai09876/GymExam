<?php
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>System Activity Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📋 System Activity Audit Logs</h2>
            <a href="index.php" class="btn btn-secondary btn-sm">⬅️ Back to Control Dashboard</a>
        </div>
        <div class="card p-3 shadow-sm">
            <table class="table table-striped table-bordered table-sm m-0">
                <thead class="table-dark">
                    <tr>
                        <th>Timestamp</th>
                        <th>User Account</th>
                        <th>Action Type</th>
                        <th>Target Database Table</th>
                        <th>Detailed Operation Breakdown</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM activity_logs ORDER BY performed_at DESC");
                    if($res->num_rows == 0):
                    ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No actions have been registered yet.</td></tr>
                    <?php 
                    endif;
                    while($row = $res->fetch_assoc()): 
                        $badge = 'bg-secondary';
                        if($row['operation_type']=='CREATE') $badge = 'bg-success';
                        if($row['operation_type']=='UPDATE') $badge = 'bg-warning text-dark';
                        if($row['operation_type']=='DELETE') $badge = 'bg-danger';
                    ?>
                    <tr>
                        <td><small class="text-monospace"><?= $row['performed_at'] ?></small></td>
                        <td><strong>@<?= htmlspecialchars($row['username']) ?></strong></td>
                        <td><span class="badge <?= $badge ?>"><?= $row['operation_type'] ?></span></td>
                        <td><code><?= htmlspecialchars($row['target_table']) ?></code></td>
                        <td><?= htmlspecialchars($row['details']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
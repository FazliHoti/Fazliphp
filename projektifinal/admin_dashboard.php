<?php
echo '<link rel="stylesheet" href="style.css">';
require 'db.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Access Denied.");
}

$stmt = $pdo->query("SELECT activity_log.*, users.username FROM activity_log 
                     JOIN users ON activity_log.user_id = users.id 
                     ORDER BY log_time DESC");
$logs = $stmt->fetchAll();
?>

<h2>System Activity Log</h2>
<table border="1">
    <tr>
        <th>User</th>
        <th>Action</th>
        <th>Time</th>
    </tr>
    <?php foreach ($logs as $log): ?>
    <tr>
        <td><?php echo $log['username']; ?></td>
        <td><?php echo $log['action']; ?></td>
        <td><?php echo $log['log_time']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<a href="index.php">Back</a>
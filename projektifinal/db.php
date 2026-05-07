<?php
$host = 'localhost';
$dbname = 'projektifinal';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// THIS IS THE MISSING FUNCTION
function logActivity($pdo, $userId, $action) {
    $stmt = $pdo->prepare("INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
    $stmt->execute([$userId, $action]);
}
?>
<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$stmt = $pdo->query("SELECT * FROM songs ORDER BY id DESC");
$songs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MusicHub Premium</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">🎵 MusicHub</div>
    <ul class="nav-menu">
        <li class="nav-item"><a href="index.php" class="nav-link active">Home</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Search</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Your Library</a></li>
    </ul>

    <div style="margin-top: 40px;">
        <p style="color: var(--text-dim); font-size: 12px; text-transform: uppercase;">Admin Tools</p>
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="upload.php" class="nav-link">Upload Music</a>
            <a href="admin_dashboard.php" class="nav-link">User Activity</a>
        <?php endif; ?>
        <a href="logout.php" class="nav-link" style="color: #ff4d4d;">Logout</a>
    </div>
</div>

<!-- Main content -->
<div class="main-content">
    <div class="hero">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <p>Your daily mix of high-fidelity music is ready.</p>
    </div>

    <h2>Listen Now</h2>

    <?php if (empty($songs)): ?>
        <div style="text-align: center; padding: 100px; background: var(--glass); border-radius: 20px;">
            <p style="font-size: 24px; color: var(--text-dim);">No music found in the database.</p>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="upload.php" style="color: var(--accent);">Upload the first song to get started →</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="music-grid">
            <?php foreach ($songs as $song): ?>
            <div class="song-card">
                <div class="album-art">🎧</div>
                <span class="song-title"><?php echo htmlspecialchars($song['title']); ?></span>
                <span class="song-artist"><?php echo htmlspecialchars($song['artist']); ?></span>
                <audio controls>
                    <source src="<?php echo $song['file_path']; ?>" type="audio/mpeg">
                </audio>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: /Fazliphp/projektifinal/auth/login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM songs WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$songs = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">My library</p>
            <h1>Your uploaded tracks</h1>
            <p class="subtext">Manage the songs you have shared and play them with the built-in player.</p>
        </div>
    </div>

    <?php if (empty($songs)): ?>
        <div class="empty-state">You haven't uploaded any tracks yet. Head to upload a song and start sharing your music.</div>
    <?php else: ?>
        <div class="song-grid">
            <?php foreach ($songs as $s): ?>
                <div class="song-card" onclick="playSong('../assets/uploads/audio/<?= $s['audio_file'] ?>', '<?= addslashes($s['title']) ?>', '<?= addslashes($s['artist']) ?>')">
                    <img src="../assets/uploads/covers/<?= htmlspecialchars($s['cover_art']) ?>" alt="Cover art for <?= htmlspecialchars($s['title']) ?>">
                    <div class="song-meta">
                        <div>
                            <h4><?= htmlspecialchars($s['title']) ?></h4>
                            <p><?= htmlspecialchars($s['artist']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
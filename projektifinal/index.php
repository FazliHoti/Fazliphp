<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">Curated for your next listen</p>
            <h1>Featured Tracks</h1>
            <p class="subtext">Discover the latest uploads, fresh cover art, and smooth playback in one place.</p>
        </div>
        <div class="hero-card">
            <span class="hero-chip">Fresh mix</span>
            <h2>Listening never looked this good.</h2>
            <p>Tap any track card below to play instantly while you browse the collection.</p>
        </div>
    </div>

    <?php
    $songs = $pdo->query("SELECT * FROM songs ORDER BY created_at DESC")->fetchAll();
    ?>

    <?php if (empty($songs)): ?>
        <div class="empty-state">No songs have been uploaded yet. Be the first to share your music.</div>
    <?php else: ?>
        <div class="song-grid">
            <?php foreach ($songs as $s): ?>
                <div class="song-card" onclick="playSong('assets/uploads/audio/<?= $s['audio_file'] ?>', '<?= addslashes($s['title']) ?>', '<?= addslashes($s['artist']) ?>')">
                    <img src="assets/uploads/covers/<?= htmlspecialchars($s['cover_art']) ?>" alt="Cover art for <?= htmlspecialchars($s['title']) ?>">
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

<?php include 'includes/footer.php'; ?>
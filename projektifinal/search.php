<?php
session_start();
require_once 'config/db.php';

$search = trim($_GET['q'] ?? '');
$songs = [];
if ($search !== '') {
    $like = "%{$search}%";
    $stmt = $pdo->prepare("SELECT * FROM songs WHERE title LIKE ? OR artist LIKE ? OR genre LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$like, $like, $like]);
    $songs = $stmt->fetchAll();
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">Search the library</p>
            <h1>Find the perfect track</h1>
            <p class="subtext">Search by title, artist, or genre to discover what fits your mood.</p>
        </div>
    </div>

    <div class="form-card">
        <form method="get" action="search.php">
            <div class="form-field">
                <label for="q">Search songs</label>
                <input class="input-field" id="q" name="q" type="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search songs, artists, genres...">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Search</button>
            </div>
        </form>
    </div>

    <?php if ($search !== ''): ?>
        <?php if (empty($songs)): ?>
            <div class="empty-state">No tracks matched "<?= htmlspecialchars($search) ?>". Try another keyword.</div>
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
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
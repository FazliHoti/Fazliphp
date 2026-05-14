<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: /Fazliphp/projektifinal/auth/login.php");
    exit;
}

$uploadMessage = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $artist = $_POST['artist'];
    $genre = $_POST['genre'];
    
    $audioExt = pathinfo($_FILES['audio']['name'], PATHINFO_EXTENSION);
    $coverExt = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
    
    $audioName = uniqid() . "." . $audioExt;
    $coverName = uniqid() . "." . $coverExt;

    if (move_uploaded_file($_FILES['audio']['tmp_name'], "../assets/uploads/audio/" . $audioName) &&
        move_uploaded_file($_FILES['cover']['tmp_name'], "../assets/uploads/covers/" . $coverName)) {
        
        $stmt = $pdo->prepare("INSERT INTO songs (user_id, title, artist, genre, audio_file, cover_art) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $artist, $genre, $audioName, $coverName]);
        $uploadMessage = 'Your track has been uploaded successfully.';
    } else {
        $uploadMessage = 'Upload failed. Please try again.';
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">Upload your music</p>
            <h1>Share your next track</h1>
            <p class="subtext">Add cover art, artist details, and a genre so listeners can discover your work.</p>
        </div>
    </div>

    <div class="form-card">
        <?php if ($uploadMessage): ?>
            <div class="no-results"><?= htmlspecialchars($uploadMessage) ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-field">
                <label for="title">Song title</label>
                <input class="input-field" id="title" name="title" type="text" required placeholder="The name of your track">
            </div>
            <div class="form-field">
                <label for="artist">Artist</label>
                <input class="input-field" id="artist" name="artist" type="text" required placeholder="Artist or band name">
            </div>
            <div class="form-field">
                <label for="genre">Genre</label>
                <input class="input-field" id="genre" name="genre" type="text" required placeholder="Genre, e.g. Hip-hop, Pop, Electronic">
            </div>
            <div class="form-field">
                <label for="audio">Audio file</label>
                <input class="input-field" id="audio" name="audio" type="file" accept="audio/*" required>
                <span class="file-note">MP3, WAV, or OGG files are supported.</span>
            </div>
            <div class="form-field">
                <label for="cover">Cover art</label>
                <input class="input-field" id="cover" name="cover" type="file" accept="image/*" required>
                <span class="file-note">Choose a striking cover image for your song.</span>
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Upload track</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
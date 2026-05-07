    <?php
    echo '<link rel="stylesheet" href="style.css">';
require 'db.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Access Denied.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['music'])) {
    $title = $_POST['title'];
    $artist = $_POST['artist'];
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["music"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["music"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO songs (title, artist, file_path) VALUES (?, ?, ?)");
        $stmt->execute([$title, $artist, $target_file]);
        logActivity($pdo, $_SESSION['user_id'], "Uploaded song: $title");
        echo "Song uploaded successfully!";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Song Title" required><br>
    <input type="text" name="artist" placeholder="Artist" required><br>
    <input type="file" name="music" accept="audio/*" required><br>
    <button type="submit">Upload</button>
</form>
<a href="index.php">Back</a>    
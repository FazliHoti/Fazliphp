<?php
session_start();
require_once '../config/db.php';

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$user || !$email || !$password) {
        $errorMessage = 'Please fill out every field.';
    } else {
        $passHash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$user, $email, $passHash])) {
            header("Location: /Fazliphp/projektifinal/auth/login.php?success=AccountCreated");
            exit;
        } else {
            $errorMessage = 'Unable to create account. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">New account</p>
            <h1>Create your MusicPortal profile</h1>
            <p class="subtext">Join and start uploading your own tracks with a fresh modern interface.</p>
        </div>
    </div>

    <div class="form-card">
        <?php if ($errorMessage): ?>
            <div class="no-results"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-field">
                <label for="username">Username</label>
                <input class="input-field" id="username" name="username" type="text" required placeholder="Choose a username">
            </div>
            <div class="form-field">
                <label for="email">Email address</label>
                <input class="input-field" id="email" name="email" type="email" required placeholder="you@example.com">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input class="input-field" id="password" name="password" type="password" required placeholder="Create a secure password">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Create account</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php
session_start();
require_once '../config/db.php';

$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: /Fazliphp/projektifinal/index.php");
            exit;
        }
    }

    $errorMessage = 'Invalid email or password.';
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <div>
            <p class="eyebrow">Welcome back</p>
            <h1>Login to your account</h1>
            <p class="subtext">Access your library, upload new tracks, and manage your profile with one beautiful interface.</p>
        </div>
    </div>

    <div class="form-card">
        <?php if ($errorMessage): ?>
            <div class="no-results"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'AccountCreated'): ?>
            <div class="no-results">Your account was created successfully. Please log in below.</div>
        <?php endif; ?>

        <form method="post">
            <div class="form-field">
                <label for="email">Email address</label>
                <input class="input-field" id="email" name="email" type="email" required placeholder="you@example.com">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input class="input-field" id="password" name="password" type="password" required placeholder="Enter your password">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Login</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
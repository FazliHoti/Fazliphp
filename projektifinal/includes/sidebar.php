<div class="sidebar">
    <div class="logo">
        <h2>MusicPortal</h2>
    </div>
    <nav>
        <ul>
            <li><a href="/Fazliphp/projektifinal/index.php">Home</a></li>
            <li><a href="/Fazliphp/projektifinal/search.php">Search</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="/Fazliphp/projektifinal/songs/upload.php">Upload Song</a></li>
                <li><a href="/Fazliphp/projektifinal/user/my_uploads.php">My Library</a></li>
                <li><a href="/Fazliphp/projektifinal/auth/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/Fazliphp/projektifinal/auth/login.php">Login</a></li>
                <li><a href="/Fazliphp/projektifinal/auth/register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
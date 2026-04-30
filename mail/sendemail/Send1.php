<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Send Email</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
h2 {
    text-align: center;
}
input, textarea {
    width: 100%;
    margin: 8px 0;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
textarea {
    height: 80px;
}
button {
    width: 100%;
    padding: 10px;
    background: #4facfe;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #007bff;
}
.msg {
    text-align: center;
    margin-bottom: 10px;
    font-size: 14px;
}
.success { color: green; }
.error { color: red; }
</style>

</head>
<body>

<div class="box">
    <h2>Send Email</h2>

    <!-- Messages from submit1.php -->
    <?php if (isset($_GET['success'])): ?>
        <div class="msg success">Message sent successfully!</div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="msg error">Something went wrong!</div>
        <?php if (!empty($_GET['info'])): ?>
            <div class="msg error"><?php echo htmlspecialchars($_GET['info']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_email'): ?>
            <div class="msg error">Please enter a valid email address.</div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'empty_fields'): ?>
            <div class="msg error">Subject and message are required.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="submit1.php" method="post">
        <input type="email" name="email" placeholder="Recipient email" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit" name="submit">Send</button>
    </form>
</div>

</body>
</html>

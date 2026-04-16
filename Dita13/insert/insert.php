<?php 
session_start(); 
$con = mysqli_connect('localhost', 'root', '', 'test22');

if (!$con) { die("Lidhja dështoi: " . mysqli_connect_error()); }

$statusMsg = "";

if(isset($_POST['upload'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $color = mysqli_real_escape_string($con, $_POST['color']);
    $price = floatval($_POST['price']); 
    $quantity = intval($_POST['quantity']);

    $imageName = $_FILES['fileUpload']['name'];
    $imageTmp = $_FILES['fileUpload']['tmp_name'];
    $uploadDir = 'uploads/';
    
    if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

    // We use the actual filename to check for duplicates in the folder
    $targetFile = $uploadDir . basename($imageName);

    // --- NEW: DUPLICATE CHECK LOGIC ---
    // This checks if EITHER the name OR the image_url already exists
    $checkQuery = "SELECT * FROM products WHERE name = '$name' OR image_url = '$targetFile'";
    $result = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        $statusMsg = "<div class='msg error'>Gabim: Ky emër ose kjo foto është përdorur më parë!</div>";
    } else {
        // Only proceed if no duplicate was found
        if(move_uploaded_file($imageTmp, $targetFile)) {
            $sql = "INSERT INTO products (name, color, price, quantity, image_url) 
                    VALUES ('$name', '$color', '$price', '$quantity', '$targetFile')";
            
            if(mysqli_query($con, $sql)) {
                $statusMsg = "<div class='msg success'>Produkti u shtua me sukses!</div>";
            } else {
                $statusMsg = "<div class='msg error'>SQL Error: " . mysqli_error($con) . "</div>";
            }
        } else {
            $statusMsg = "<div class='msg error'>File Error: Nuk u ngarkua fotoja.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shto Produkt</title>
    <style>
    body { 
        font-family: 'Inter', system-ui, -apple-system, sans-serif; 
        background: #fafafa; 
        display: flex; 
        justify-content: center; 
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .card { 
        background: #ffffff; 
        padding: 40px; 
        border: 3px solid #000; /* Bold outline */
        border-radius: 0px; /* Sharp edges for a high-end look */
        box-shadow: 12px 12px 0px #000; /* Hard offset shadow */
        width: 100%;
        max-width: 400px; 
    }
    h2 { 
        text-align: left; 
        color: #000; 
        font-weight: 900;
        text-transform: uppercase;
        font-size: 2rem;
        margin-bottom: 30px;
        letter-spacing: -1px;
    }
    input { 
        width: 100%; 
        padding: 15px; 
        margin: 10px 0; 
        border: 2px solid #000; 
        border-radius: 0; 
        box-sizing: border-box; 
        font-size: 1rem;
        transition: transform 0.1s;
    }
    input:focus {
        outline: none;
        background: #f0f0f0;
        transform: translate(-2px, -2px);
        box-shadow: 4px 4px 0 #000;
    }
    button { 
        width: 100%; 
        padding: 15px; 
        background: #ccff00; /* Cyber Lime */
        color: #000; 
        border: 2px solid #000; 
        border-radius: 0; 
        cursor: pointer; 
        font-weight: 800; 
        text-transform: uppercase;
        margin-top: 20px;
        transition: all 0.1s;
    }
    button:hover { 
        background: #b8e600;
        transform: translate(-4px, -4px);
        box-shadow: 6px 6px 0 #000;
    }
    button:active {
        transform: translate(0, 0);
        box-shadow: 0 0 0 #000;
    }
    .msg { 
        padding: 12px; 
        border: 2px solid #000;
        margin-bottom: 20px; 
        font-weight: 600;
        text-align: center; 
    }
    .success { background: #81ffb4; color: #000; }
    .error { background: #ff7a7a; color: #000; }
    
    .nav { 
        display: inline-block; 
        margin-top: 25px; 
        color: #000; 
        text-decoration: underline; 
        text-decoration-thickness: 2px;
        font-weight: 700; 
        font-size: 0.9rem;
    }
    .nav:hover {
        background: #000;
        color: #fff;
    }
</style>
</head>
<body>
    <div class="card">
        <h2>🚀 Shto Produkt</h2>
        <?php echo $statusMsg; ?>
        <form method="post" action="" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Emri i produktit" required>
            <input type="text" name="color" placeholder="Ngjyra">
            <input type="number" step="0.01" name="price" placeholder="Çmimi" required>
            <input type="number" name="quantity" placeholder="Sasia" required>
            <p style="font-size: 0.8rem; color: #666; margin: 5px 0;">Zgjidhni foton:</p>
            <input type="file" name="fileUpload" required>
            <button type="submit" name="upload">Ruaj Produktin</button>
        </form>
        <a href="ViewProduct.php" class="nav">Shiko Produktet e Ruajtura &rarr;</a>
    </div>
</body>
</html>
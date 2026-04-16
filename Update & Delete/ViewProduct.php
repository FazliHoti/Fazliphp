<?php 
session_start(); 
$con = mysqli_connect('localhost', 'root', '', 'test22');

if (!$con) {
    die("Lidhja dështoi: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shiko Produktet</title>
<style>
    body { 
        font-family: 'Inter', sans-serif; 
        background: #fafafa; 
        margin: 0; 
        padding: 40px 20px; 
    }

    .container { 
        max-width: 1000px; 
        margin: auto; 
        background: white; 
        padding: 40px; 
        border: 3px solid #000; 
        box-shadow: 12px 12px 0px #000; 
    }

    h2 { 
        margin-top: 0; 
        font-weight: 900; 
        text-transform: uppercase; 
        font-size: 2.2rem; 
    }

    .btn-add { 
        float: right; 
        padding: 12px 24px; 
        background: #ccff00; 
        color: #000; 
        text-decoration: none; 
        border: 3px solid #000; 
        font-weight: 800; 
        text-transform: uppercase;
    }

    /* THE FIX IS HERE */
    table { 
        width: 100%; 
        border-collapse: collapse; /* Changed from separate to collapse */
        margin-top: 40px; 
        border: 3px solid #000;
    }

    th { 
        background: #000; 
        color: #fff; 
        text-align: left; 
        padding: 15px; 
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    td { 
        padding: 20px; 
        border: 1.5px solid #000; /* Consistent borders for all sides */
        vertical-align: middle; 
        font-weight: 600;
        background: #fff;
    }

    .prod-img { 
        width: 70px; 
        height: 70px; 
        object-fit: cover; 
        border: 2px solid #000; 
        display: block;
    }

    /* Full-cell highlight for the price column */
    .price { 
        background: #ccff00 !important; 
        text-align: center;
        font-weight: 900;
        font-size: 1.1rem;
    }
</style>
</head>
<body>

<div class="container">
    <h2>📦 Lista e Produkteve</h2>
    
    <a href="insert.php" class="btn-add">&plus; Shto Produkt të Ri</a>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Emri</th>
                <th>Ngjyra</th>
                <th>Çmimi</th>
                <th>Sasia</th>
                <th>Delete product</th>
                <th>Update product</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($con, "SELECT * FROM products ORDER BY id DESC");
            
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td><img src='" . $row['image_url'] . "' class='prod-img' alt='Foto'></td>";
                    echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong></td>";
                    echo "<td>" . htmlspecialchars($row['color']) . "</td>";
                    echo "<td class='price'>$" . number_format($row['price'], 2) . "</td>";
                    echo "<td>" . $row['quantity'] . " copë</td>";
                    echo "<td><a href='delete.php?delete=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")' style='color: red; font-weight: 700;'>Delete</a></td>";
                    echo "<td><a href='update.php?id=" . $row['id'] . "' style='color: green; font-weight: 700;'>Update</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding: 30px;'>Nuk ka produkte në database.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
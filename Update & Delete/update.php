<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <title> Update </title>
</head>

<body>
    <?php
    try {
        include('connect.php');

        if(isset($_GET['update'])){
            $update_id = $_GET['update'];
            $select = "SELECT * FROM products  WHERE id=:id";
            $query = $conn->prepare($select);
            $query->bindParam(':id', $update_id);
            $query->execute();
            $row = $query->fetch(PDO::FETCH_ASSOC);
?>
    <form method='post' action="update_ID.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
        File Name:<input type="text" name="name" value="<?php echo $row['fileName'];?>">
        <br><br>
        File Upload:<input type="file" name="fileUpload" placeholder="../assets/<?php echo $row['fileUpload'];?>">
        <img src="../assets/<?php echo $row['fileUpload'];?>" width="100" height="100">
        <br><br>
        File Description:<textarea name="description" cols="30" rows="20"><?php echo $row['fileDescription'];?>
                </textarea>
        <br><br>
        <input type="submit" name="update" value="Update">
    </form>
    <?php 
        }
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
?>
</body>

</html>
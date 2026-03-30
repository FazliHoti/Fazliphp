<!DOCTYPE html>   
<html lang="en">
    <head>
        <title>Insert to WEB</title>
    </head>
    <body>
        <div>
            <?php
            try{
                include('connect.php');
                if(isset($_GET['id'])){
                    $id = $_GET['id'];
                    $select = "SELECT * FROM upload WHERE id=:id";
                    $query = $conn->prepare($select);
                    $query->bindParam(':id', $id);
                    $query->execute();
                    $row = $query->fetch(PDO::FETCH_ASSOC);

                     $fileID = $row['id'];
                        $fileName = $row['fileName'];
                        $fileUpload = $row['fileUpload'];
                        $description = $row['fileDescription'];
                        ?>
                        <h2>
                            <a href="insert.php">
                                <?php echo $fileName; ?>
                            </a>
                        </h2>
                        <p>
                        <img src="../assests/<?php echo $fileUpload?>">
                        </p>
                        <?php
                }
            } catch(PDOException $e){
                echo "Error: " . $e->getMessage();
            }
             ?>
        </div>
       
    </body>
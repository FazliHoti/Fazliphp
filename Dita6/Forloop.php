<?php
        for($z=0;$z<=10;$z++)
        {
            echo 'Numri eshte:  '.$z."<br>";
            if($z==6)
            {
                continue;
            }   
        }
    ?>

<?php 
        $txt = array(1,28,3,4,5,6,7,90);
        sort(array: $txt);
        foreach($txt as $x)
        {
            echo $x."<br>";
        }
    ?>
<br>
    <?php
        for($x=0;$x<=10;$x+=2)
        {
         for($y=1;$y<=5;$y++)
            {
                echo $y."  ";
            }
            echo "<br>";
        }
    ?>
    <br><br>
    <?php
        for($x=1; $x<=5; $x++)
        {
         for($y=1; $y<=5; $y++)
            {
                echo $x .'  ';
            }
            echo "<br>";
        }
    ?>
    <br><br>
    <?php
        $z = 1;
        for($x=1; $x<=5; $x++){
         for($y=1; $y<=5
         .; $y++)
            {
                echo $z .'  ';
                $z++;
            }
            $z = $x+1;
            echo "<br>";
        }
        ?>

        
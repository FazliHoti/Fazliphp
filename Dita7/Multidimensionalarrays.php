<?php
    $arr = array(
        array(4,"Prizren",20600,"Kalaja"),
        array(1,"Prishtine",10000,"Newborn"),
        array(7,"Gjakove",50000,"Qershia")
    );
    $c = count($arr);
    $a = count($arr)+1;

for ($row = 0; $row < $c; $row++) {
    for ($col = 0; $col < $a; $col++) {
        echo $arr[$row][$col] . "  ";
    }
    echo "<br>";
}
?>

<br>
<br>

<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= $x; $y++) {
        echo "* ";
    }
    echo "<br>";
}
?>

<br><br>

<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 5; $y >= $x; $y--) {
        echo "* ";
    }
    echo "<br>";
}
?>

<br><br>

<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= 5; $y++) {
        if ($x == $y) {
            echo "X ";
        } else {
            echo "O ";
        }
    }
    echo "<br>";
}
?>

<br><br>

<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= 5; $y++) {
        if ($x + $y == 6) {
            echo "X ";
        } 
        else {
            echo "O ";
        }
    }
    echo "<br>";
}
?>
<br><br>
<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= 5; $y++) {
        if ($x + $y == 6) {
            echo "X ";
        } 
        elseif ($x == $y) {
            echo "X ";
        }
        else {
            echo "O ";
        }
    }
    echo "<br>";
}
?>

<br><br>

<?php
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= 5; $y++) {
        if ($x + $y == 6 || $x == $y) {
            echo "X ";
        } 
        else {
            echo "O ";
        }
    }
    echo "<br>";
}
?>
<?php
    function nr(int $a, int $b, int $c) 
    {
        if($a > $b) {
            if($a > $c) {
                return "A ($a) Eshte me e madhe";
            } else {
                return "C ($c) Eshte me e madhe";
            }
        } 
        else {
            if($b > $c) {
                return "B ($b) Eshte me e madhe";
            } else {
                return "C ($c) Eshte me e madhe";
            }
        }
    }

    echo nr(15, 25, 10);
    ?>

<hr>
<?php
    function Faktorial($n) {
        $res = 1;
        for ($i = 1; $i <= $n; $i++) {
            $res *= $i;
        }
        return $res;
    }

    $list = [3, 5, 12, 20, 35, 200];

    foreach ($list as $num) {
        echo "Faktoriali i $num eshte: " . Faktorial($num) . "<br>";
    }
?>
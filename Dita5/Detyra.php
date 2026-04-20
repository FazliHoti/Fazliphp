<?php
$txt = Array("Prizren","Prishtine","Digjitale");
			rSort($txt);
        
			$y = count($txt);
        
			for($z=0; $z<$y; $z++)
			{
				echo $txt[$z];
				echo "<br>";
			}
?>
<br>
<br>
<?php
$matrix = [];
for ($i = 1; $i <= 4; $i++) {
    $row = [];
    for ($j = 1; $j <= 4; $j++) {
        $row[] = $i;
    }
    $matrix[] = $row;
}
foreach ($matrix as $row) {
    foreach ($row as $num) {
        echo $num . " ";
    }
    echo "<br>";
}
?>
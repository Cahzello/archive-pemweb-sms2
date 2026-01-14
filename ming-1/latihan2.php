<?php

$panjang = 100;
$lebar = 50;
$luas = $panjang * $lebar;
$keliling = 2 * $panjang + 2 * $lebar;

echo "<pre><h1>Menghitung luas dan keliling persegi panjang<br>";
echo "========================================<br>";
echo "Panjang 	= $panjang <br>";
echo "lebar		= $lebar <br>";
echo "========================================<br>";
echo "luas 		= $luas <br>";
echo "keliling 	= $keliling";
?>
<table border=1>
	<tr>
		<td>Luas
	</tr>
	<tr>
		<td><?php echo $luas ?>
	</tr>
</table>
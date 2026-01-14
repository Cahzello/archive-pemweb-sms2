<?php
$barang = [
	["nama" => "Kopi	", "Harga" => "5000", "jumlah" => 3],
	["nama" => "Air Mineral", "Harga" => "3000", "jumlah" => 4],
	["nama" => "Teh Botol", "Harga" => "7000", "jumlah" => 5]
];

echo "<center><pre>Warung Bi Eha <br>";
echo "============================================================= <br>";
echo "Nama barang		Harga		Jumlah		Total<br>";
echo "============================================================= <br>";
$totalSemua = 0;

for($i=0; $i < 3; $i++){
	$bar = $barang[$i]['nama'];
	$har = $barang[$i]['Harga'];
	$jum = $barang[$i]['jumlah'];
	$total = $barang[$i]['Harga'] * $barang[$i]['jumlah'];
	$totalSemua = $totalSemua + $total;
	echo "$bar		$har		$jum		$total<br>";
}

$persen = $totalSemua * 0.1;
$diskon = $totalSemua - $persen;
echo "============================================================= <br>";
echo "Total Semua						$totalSemua<br>";
echo "Diskon 10%						$persen<br>";
echo "============================================================= <br>";
echo "Total Bayar						$diskon<br>";
echo "============================================================= <br>";






<head>
	<title>Latihan 6</title>
</head>

<table border=10>
<tr><th>Nama Karyawan<th>Bagian<th>Masuk<th>Anak<th>Gaji Pokok <th> Tunjangan Anak
	<th> Lama Kerja <th> Tunjangan Kerja <th> Total Gaji

<?php

$namaKaryawan = ["Rita", "Bianka", "Kiana", "Theresa", "Mei", "Bronya"];
$bagian = ["HRD", "Keuangan", "IT", "IT", "Keuangan", "IT"];
$masuk = [2020, 2021, 2020, 2021, 2020, 2022];
$anak = [2, 4, 6, 141, 2, 6];

$totalSemuaGaji =0;

for($i=0; $i<6; $i++){
	$gajipokok;
	if($bagian[$i] == "HRD"){
		$gajipokok = 8000000;
	} else if ($bagian[$i] == "Keuangan"){
		$gajipokok = 6000000;
	} else if ($bagian[$i] == "IT"){
		$gajipokok = 7000000;
	} else { $gajipokok = 0; }
	
	$persenanAnak = $anak[$i] * 0.1; 
	$tjAnak = $gajipokok * $persenanAnak;
	
	$lamaKerja = 2025 - $masuk[$i];
	
	$persenanLamaKerja = $lamaKerja * 0.1;
	$tjKerja = $gajipokok * $persenanLamaKerja;
	
	$totalGaji = $gajipokok + $tjAnak + $tjKerja;
	
	$totalSemuaGaji += $totalGaji;
	
	echo "<tr>
	<td>$namaKaryawan[$i]
	<td>$bagian[$i]
	<td>$masuk[$i]
	<td>$anak[$i]
	<td>$gajipokok
	<td>$tjAnak
	<td>$lamaKerja
	<td>$tjKerja
	<td>$totalGaji
	";
	
}

echo "<tr><td colspan=8>Total Semua Gaji<td>$totalSemuaGaji";
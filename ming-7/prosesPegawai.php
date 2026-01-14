<center>
<table>
<hr>
<h1>Menampilkan Gaji Pegawai
<hr>
<?php

$namaPegawai = $_POST['namaPegawai'];
$bagian = $_POST['bagian'];
$pendidikan = $_POST['pendidikan'];

$gajiPokok = 0;

$listGaji = [
	"D3" => [
		"IT" => 3000000,
		"PRODUKSI" => 4000000,
		"KEUANGAN" => 3500000,
	],
	"S1" => [
		"IT" => 7000000,
		"PRODUKSI" => 5000000,
		"KEUANGAN" => 4500000,
	],
	"S2" => [
		"IT" => 9000000,
		"PRODUKSI" => 8000000,
		"KEUANGAN" => 6000000,
	],
];

$gajiPokok = $listGaji[$pendidikan][$bagian] ?? 0;

$totalGaji = $gajiPokok;

$persenanAnak = 0;
$persenanMakan = 0;
$persenanTransport = 0;

if (isset($_POST['anak'])){
	$persenanAnak = (5/100) * $gajiPokok;
	$totalGaji += $persenanAnak;
}
if (isset($_POST['makan'])){
	$persenanMakan = (10/100) * $gajiPokok;
	$totalGaji += $persenanMakan;
}
if (isset($_POST['transport'])){
	$persenanTransport = (15/100) * $gajiPokok;
	$totalGaji += $persenanTransport;
}


echo "<tr><td>Nama Pegawai <td>:<td> $namaPegawai";
echo "<tr><td>Bagian <td>:<td>$bagian";
echo "<tr><td>Pendidikan Pegawai <td>:<td> $pendidikan";
echo "<tr><td colspan=3><hr>";
echo "<tr><td>Gaji Pokok <td >:<td align=right> $gajiPokok";
echo "<tr><td colspan=3><hr>";
echo "<tr><td>Anak <td align=right>:<td align=right> $persenanAnak";
echo "<tr><td>Makan <td align=right>:<td align=right> $persenanMakan";
echo "<tr><td>transport <td align=right>:<td align=right> $persenanTransport";
echo "<tr><td colspan=3><hr>";
echo "<tr><td>Gaji Total <td align=right>:<td align=right> $totalGaji";











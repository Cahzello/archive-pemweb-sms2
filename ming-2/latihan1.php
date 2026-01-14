<?php

$DataKaryawan = [
	["nama" => "Rita", "Bagian" => "HRD", "Masuk" => 2020, "Anak" => 2],
	["nama" => "Dewi", "Bagian" => "Keuangan", "Masuk" => 2021, "Anak" => 1],
	["nama" => "Budi", "Bagian" => "IT", "Masuk" => 2020, "Anak" => 2],
	["nama" => "Dony", "Bagian" => "IT", "Masuk" => 2020, "Anak" => 1],
	["nama" => "Sintia", "Bagian" => "Keuangan", "Masuk" => 2022, "Anak" => 3],
];

$Gaji = [
	"HRD" => 8000000,
	"Keuangan" => 6000000,
	"IT" => 7000000,
];

$totalGajiPerusahaan = 0;

$iterate = 0;
$nama = $DataKaryawan[$iterate]["nama"];
$bagian = $DataKaryawan[$iterate]["Bagian"];
$masuk = $DataKaryawan[$iterate]["Masuk"];
$anak = $DataKaryawan[$iterate]["Anak"];
if ($bagian == "HRD"){
	$gajiPokok = $Gaji["HRD"];
} else if ($bagian == "Keuangan") {
	$gajiPokok = $Gaji["Keuangan"];
} else if ($bagian == "IT") {
	$gajiPokok = $Gaji["IT"];
} else {
	$gajiPokok = 0;
}
$lamaKerja = 2025 - $masuk;
$tunjanganAnak = 0.1 * $anak;
$tunjanganAkhir = $gajiPokok * $tunjanganAnak;
$gajiTotal = $gajiPokok + $tunjanganAkhir;
$totalGajiPerusahaan = $totalGajiPerusahaan + $gajiTotal;

echo "<pre>Program Gaji <br>";
echo "==================================================================================================================================================<br>";
echo "Nama Karyawan		Bagian		Masuk		Anak		GajiPokok		Lama Kerja		TJAnak		GajiTotal<br>";
echo "==================================================================================================================================================<br>";
echo "$nama 			$bagian		$masuk		$anak		$gajiPokok			$lamaKerja			$tunjanganAkhir		$gajiTotal<br>";
$iterate++;
$nama = $DataKaryawan[$iterate]["nama"];
$bagian = $DataKaryawan[$iterate]["Bagian"];
$masuk = $DataKaryawan[$iterate]["Masuk"];
$anak = $DataKaryawan[$iterate]["Anak"];
if ($bagian == "HRD"){
	$gajiPokok = $Gaji["HRD"];
} else if ($bagian == "Keuangan") {
	$gajiPokok = $Gaji["Keuangan"];
} else if ($bagian == "IT") {
	$gajiPokok = $Gaji["IT"];
} else {
	$gajiPokok = 0;
}
$lamaKerja = 2025 - $masuk;
$tunjanganAnak = 0.1 * $anak;
$tunjanganAkhir = $gajiPokok * $tunjanganAnak;
$gajiTotal = $gajiPokok + $tunjanganAkhir;
$totalGajiPerusahaan = $totalGajiPerusahaan + $gajiTotal;

echo "$nama 			$bagian	$masuk		$anak		$gajiPokok			$lamaKerja			$tunjanganAkhir		$gajiTotal<br>";
$iterate++;
$nama = $DataKaryawan[$iterate]["nama"];
$bagian = $DataKaryawan[$iterate]["Bagian"];
$masuk = $DataKaryawan[$iterate]["Masuk"];
$anak = $DataKaryawan[$iterate]["Anak"];
if ($bagian == "HRD"){
	$gajiPokok = $Gaji["HRD"];
} else if ($bagian == "Keuangan") {
	$gajiPokok = $Gaji["Keuangan"];
} else if ($bagian == "IT") {
	$gajiPokok = $Gaji["IT"];
} else {
	$gajiPokok = 0;
}
$lamaKerja = 2025 - $masuk;
$tunjanganAnak = 0.1 * $anak;
$tunjanganAkhir = $gajiPokok * $tunjanganAnak;
$gajiTotal = $gajiPokok + $tunjanganAkhir;
$totalGajiPerusahaan = $totalGajiPerusahaan + $gajiTotal;

echo "$nama 			$bagian		$masuk		$anak		$gajiPokok			$lamaKerja			$tunjanganAkhir		$gajiTotal<br>";
$iterate++;
$nama = $DataKaryawan[$iterate]["nama"];
$bagian = $DataKaryawan[$iterate]["Bagian"];
$masuk = $DataKaryawan[$iterate]["Masuk"];
$anak = $DataKaryawan[$iterate]["Anak"];
if ($bagian == "HRD"){
	$gajiPokok = $Gaji["HRD"];
} else if ($bagian == "Keuangan") {
	$gajiPokok = $Gaji["Keuangan"];
} else if ($bagian == "IT") {
	$gajiPokok = $Gaji["IT"];
} else {
	$gajiPokok = 0;
}
$lamaKerja = 2025 - $masuk;
$tunjanganAnak = 0.1 * $anak;
$tunjanganAkhir = $gajiPokok * $tunjanganAnak;
$gajiTotal = $gajiPokok + $tunjanganAkhir;
$totalGajiPerusahaan = $totalGajiPerusahaan + $gajiTotal;

echo "$nama 			$bagian		$masuk		$anak		$gajiPokok			$lamaKerja			$tunjanganAkhir		$gajiTotal<br>";
$iterate++;
$nama = $DataKaryawan[$iterate]["nama"];
$bagian = $DataKaryawan[$iterate]["Bagian"];
$masuk = $DataKaryawan[$iterate]["Masuk"];
$anak = $DataKaryawan[$iterate]["Anak"];
if ($bagian == "HRD"){
	$gajiPokok = $Gaji["HRD"];
} else if ($bagian == "Keuangan") {
	$gajiPokok = $Gaji["Keuangan"];
} else if ($bagian == "IT") {
	$gajiPokok = $Gaji["IT"];
} else {
	$gajiPokok = 0;
}
$lamaKerja = 2025 - $masuk;
$tunjanganAnak = 0.1 * $anak;
$tunjanganAkhir = $gajiPokok * $tunjanganAnak;
$gajiTotal = $gajiPokok + $tunjanganAkhir;
$totalGajiPerusahaan = $totalGajiPerusahaan + $gajiTotal;

echo "$nama 			$bagian	$masuk		$anak		$gajiPokok			$lamaKerja			$tunjanganAkhir		$gajiTotal<br>";

echo "==================================================================================================================================================<br>";
echo "Total Gaji Perusahaan															$totalGajiPerusahaan<br>";

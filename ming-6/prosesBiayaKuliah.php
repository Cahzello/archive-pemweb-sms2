<center>
    <h1>Menampilkan Biaya Kulaih
        <hr>
        <table>
            <?php
            error_reporting(0);
            $namaSiswa = $_POST['namaSiswa'];
            $prodi = $_POST['prodi'];
            $jenjang = $_POST['jenjang'];
            $registrasi = $_POST['registrasi'];
            $buku = $_POST['buku'];
            $skripsi = $_POST['skripsi'];
            $biayaKuliah = 0;
            $biayaKuliahProdi = 0;


            $spp = [
                "s1" => [
                    "TI" => 7000000,
                    "MG" => 4000000,
                    "AK" => 5000000
                ],
                "s2" => [
                    "TI" => 10000000,
                    "MG" => 5000000,
                    "AK" => 7000000
                ],
                "d3" => [
                    "TI" => 3000000,
                    "MG" => 2000000,
                    "AK" => 2500000
                ],
            ];

            switch ($jenjang) {
                case 'S1':
                    if ($prodi == "TI") {
                        $biayaKuliahProdi = $spp['s1']['TI'];
                    } else if ($prodi == 'MG') {
                        $biayaKuliahProdi = $spp['s1']['MG'];
                    } else if ($prodi == 'AK') {
                        $biayaKuliahProdi = $spp['s1']['AK'];
                    }
                    break;

                case 'S2':
                    if ($prodi == "TI") {
                        $biayaKuliahProdi = $spp['s2']['TI'];
                    } else if ($prodi == 'MG') {
                        $biayaKuliahProdi = $spp['s2']['MG'];
                    } else if ($prodi == 'AK') {
                        $biayaKuliahProdi = $spp['s2']['AK'];
                    }
                    break;

                case 'D3':
                    if ($prodi == "TI") {
                        $biayaKuliahProdi = $spp['d3']['TI'];
                    } else if ($prodi == 'MG') {
                        $biayaKuliahProdi = $spp['d3']['MG'];
                    } else if ($prodi == 'AK') {
                        $biayaKuliahProdi = $spp['d3']['AK'];
                    }
                    break;

                default:
                    $biayaKuliahProdi = "Input Tidak Valid";
                    break;
            }
            $biayaKuliah = $biayaKuliahProdi;
            if ($registrasi) {
                $biayaRegis = (10 / 100) * $biayaKuliah;
                $biayaKuliahProdi += $biayaRegis;
            }
            if ($skripsi) {
                $biayaSkripsi = (70 / 100) * $biayaKuliah;
                $biayaKuliahProdi += $biayaSkripsi;
            }

            if ($buku) {
                $biayaBuku = (5 / 100) * $biayaKuliah;
                $biayaKuliahProdi += $biayaBuku;
            }


            echo "<tr><td>Nama<td>: $namaSiswa";
            echo "<tr><td>Prodi<td>: $prodi";
            echo "<tr><td>Jenjang<td>: $jenjang";
            echo "<tr><td>SPP<td>: Rp" . number_format($biayaKuliah, 0, '.', ',');
            echo "</table> <hr> <table>";
            echo "<tr><td>Registrasi<td>: " . number_format($biayaRegis, 0, '.', ',');
            echo "<tr><td>Buku<td>: " . number_format($biayaBuku, 0, '.', ',');
            echo "<tr><td>Skripsi<td>: " . number_format($biayaSkripsi, 0, '.', ',');
            echo "</table> <hr> <table>";
            echo "<tr><td>Total<td>: " . number_format($biayaKuliahProdi, 0, '.', ',');
            echo "</table>";

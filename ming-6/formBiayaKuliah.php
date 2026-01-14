<form action="prosesBiayaKuliah.php" method="post">
    <center>
        <h2>Form Biaya Kuliah
            <hr>
            <table>
                <tr>
                    <td>Nama Siswa
                    <td>:<input type=text name=namaSiswa>
                <tr>
                    <td>Prodi
                    <td>:<select name=prodi>
                            <option value="TI">Teknik Informatika</option>
                            <option value="MG">Manajemen</option>
                            <option value="AK">Akutansi</option>
                        </select>
                <tr>
                    <td>Biaya lain
                    <td>:<input type=checkbox name=registrasi value=Registrasi>Registrasi
                <tr>
                    <td>
                    <td>:<input type=checkbox name=buku value=buku>Buku
                <tr>
                    <td>
                    <td>:<input type=checkbox name=skripsi value=skripsi>skripsi
                <tr>
                    <td>jenjang
                    <td>:<input type=radio name=jenjang value="D3">D3
                        <input type="radio" name="jenjang" value="S1">S1
                        <input type="radio" name="jenjang" value="S2">S2
            </table>
            <hr>
            <input type=submit value="proses">
            <input type=reset value="reset">
</form>
<?php
$page_title = "Formulir Data Orang Tua | SMK Negeri 1 Coding";
include('header.php');

// cek apakah ada ID_Siswa yang dikirim
if( !isset($_GET['id_siswa']) ){
    header('Location: index.php?status=gagal_id_siswa');
}

$id_siswa = $_GET['id_siswa'];
?>

    <div class="container">
        <header>
            <h3>Formulir Data Orang Tua</h3>
        </header>

        <form action="proses-orang-tua.php" method="POST">
            <fieldset>
                <input type="hidden" name="ID_Siswa" value="<?php echo $id_siswa; ?>" />
                <p>
                    <label for="Nama_Ortu">Nama Orang Tua: </label>
                    <input type="text" name="Nama_Ortu" placeholder="nama lengkap orang tua" required />
                </p>
                <p>
                    <label for="Alamat_Ortu">Alamat Orang Tua: </label>
                    <textarea name="Alamat_Ortu" required></textarea>
                </p>
                <p>
                    <label for="Agama_Ortu">Agama Orang Tua: </label>
                    <select name="Agama_Ortu" required>
                        <option>Islam</option>
                        <option>Kristen</option>
                        <option>Hindu</option>
                        <option>Budha</option>
                        <option>Atheis</option>
                    </select>
                </p>
                <p>
                    <label for="Jns_kelamin">Jenis Kelamin Orang Tua: </label>
                    <label><input type="radio" name="Jns_kelamin" value="Laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="Jns_kelamin" value="Perempuan"> Perempuan</label>
                </p>
                <p>
                    <label for="No_hp_Ortu">Nomor HP Orang Tua: </label>
                    <input type="number" name="No_hp_Ortu" placeholder="contoh: 081234567890" required />
                </p>
                <p>
                    <input type="submit" value="Daftar" name="submit_ortu" class="btn-primary" />
                </p>
            </fieldset>
        </form>
        <nav>
            <a href="index.php" class="btn"> &lt; Kembali</a>
        </nav>
    </div>
<?php include('footer.php'); ?>
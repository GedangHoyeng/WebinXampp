<?php

include("config.php");

// kalau tidak ada id di query string
if( !isset($_GET['id']) ){
    header('Location: list-siswa.php');
}

//ambil id dari query string
$id_siswa = $_GET['id'];

// buat query untuk ambil data dari database
$sql = "SELECT * FROM tabel_siswa WHERE ID_Siswa=$id_siswa";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

// jika data yang di-edit tidak ditemukan
if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");
}

?>
<?php 
$page_title = "Formulir Edit Siswa | SMK Coding";
include('header.php'); 
?>

    <div class="container">
        <header>
            <h3>Formulir Edit Siswa</h3>
        </header>

        <form action="proses-edit.php" method="POST">

            <fieldset>

                <input type="hidden" name="ID_Siswa" value="<?php echo $siswa['ID_Siswa'] ?>" />

            <p>
                <label for="Nama_Siswa">Nama: </label>
                <input type="text" name="Nama_Siswa" placeholder="nama lengkap" value="<?php echo $siswa['Nama_Siswa'] ?>" />
            </p>
            <p>
                <label for="alamat">Alamat: </label>
                <textarea name="alamat"><?php echo $siswa['alamat'] ?></textarea>
            </p>
            <p>
                <label for="Jenis_Kelamin">Jenis Kelamin: </label>
                <?php $jk = $siswa['Jenis_Kelamin']; ?>
                <label><input type="radio" name="Jenis_Kelamin" value="Laki-laki" <?php echo ($jk == 'Laki-laki') ? "checked": "" ?>> Laki-laki</label>
                <label><input type="radio" name="Jenis_Kelamin" value="Perempuan" <?php echo ($jk == 'Perempuan') ? "checked": "" ?>> Perempuan</label>
            </p>
            <p>
                <label for="agama">Agama: </label>
                <?php $agama = $siswa['agama']; ?>
                <select name="agama">
                    <option <?php echo ($agama == 'Islam') ? "selected": "" ?>>Islam</option>
                    <option <?php echo ($agama == 'Kristen') ? "selected": "" ?>>Kristen</option>
                    <option <?php echo ($agama == 'Hindu') ? "selected": "" ?>>Hindu</option>
                    <option <?php echo ($agama == 'Budha') ? "selected": "" ?>>Budha</option>
                    <option <?php echo ($agama == 'Atheis') ? "selected": "" ?>>Atheis</option>
                </select>
            </p>
            <p>
                <label for="Sekolah_asal">Sekolah Asal: </label>
                <input type="text" name="Sekolah_asal" placeholder="nama sekolah" value="<?php echo $siswa['Sekolah_asal'] ?>" />
            </p>
            <p>
                <input type="submit" value="Simpan" name="simpan" class="btn-primary" />
            </p>

            </fieldset>

        </form>
        <nav>
            <a href="list-siswa.php" class="btn"> &lt; Kembali</a>
        </nav>
    </div>
<?php include('footer.php'); ?>
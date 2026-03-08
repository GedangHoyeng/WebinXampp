<?php 
$page_title = "Formulir Pendaftaran Siswa Baru | SMK Negeri 1 Coding";
include('header.php'); 
?>

    <div class="container">
        <header>
            <h3>Formulir Pendaftaran Siswa Baru</h3>
        </header>

        <form action="proses-pendaftaran.php" method="POST">

            <fieldset>

            <p>
                <label for="Nama_Siswa">Nama Siswa: </label>
                <input type="text" name="Nama_Siswa" placeholder="nama lengkap" />
            </p>
            <p>
                <label for="alamat">Alamat: </label>
                <textarea name="alamat"></textarea>
            </p>
            <p>
                <label for="Jenis_Kelamin">Jenis Kelamin: </label>
                <label><input type="radio" name="Jenis_Kelamin" value="Laki-laki"> Laki-laki</label>
                <label><input type="radio" name="Jenis_Kelamin" value="Perempuan"> Perempuan</label>
            </p>
            <p>
                <label for="agama">Agama: </label>
                <select name="agama">
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Hindu</option>
                    <option>Budha</option>
                    <option>Atheis</option>
                </select>
            </p>
            <p>
                <label for="Sekolah_asal">Sekolah Asal: </label>
                <input type="text" name="Sekolah_asal" placeholder="nama sekolah" />
            </p>
            <p>
                <input type="submit" value="Selanjutnya" name="daftar" class="btn-primary" />
            </p>

            </fieldset>

        </form>
        <nav>
            <a href="index.php" class="btn"> &lt; Kembali</a>
        </nav>
    </div>
<?php include('footer.php'); ?>
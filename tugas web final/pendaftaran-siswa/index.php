<?php 
$page_title = "Pendaftaran Siswa Baru | SMK N 1 Coding";
include('header.php'); 
?>

    <div class="container">
        <header>
            <h3>Pendaftaran Siswa Baru</h3>
            <h1>SMK N 1 Coding</h1>
        </header>

        <nav>
            <ul>
                <li><a href="form-daftar.php" class="btn">Daftar</a></li>
                <li><a href="list-siswa.php" class="btn">Lihat Pendaftar</a></li>
                <li><a href="../websekul/" class="btn">Kembali ke Website Utama</a></li>
            </ul>
        </nav>

        <?php if(isset($_GET['status'])): ?>
        <p class="status-message <?php echo $_GET['status'] == 'sukses' ? 'sukses' : 'gagal'; ?>">
            <?php
                if($_GET['status'] == 'sukses'){
                    echo "Pendaftaran siswa baru berhasil!";
                } else {
                    echo "Pendaftaran gagal!";
                }
            ?>
        </p>
        <?php endif; ?>
    </div>
<?php include('footer.php'); ?>
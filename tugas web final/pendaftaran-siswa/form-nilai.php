<?php
$page_title = "Formulir Input Nilai Siswa | SMK Negeri 1 Coding";
include('header.php');

// cek apakah ada ID_Siswa yang dikirim
if( !isset($_GET['id_siswa']) ){
    header('Location: index.php?status=gagal_id_siswa');
}

$id_siswa = $_GET['id_siswa'];
?>

    <div class="container">
        <header>
            <h3>Formulir Input Nilai Siswa</h3>
        </header>

        <form action="proses-nilai.php" method="POST">
            <fieldset>
                <input type="hidden" name="ID_Siswa" value="<?php echo $id_siswa; ?>" />
                <p>
                    <label for="Nil_Mtk">Nilai Matematika: </label>
                    <input type="number" name="Nil_Mtk" min="0" max="100" placeholder="contoh: 85" required />
                </p>
                <p>
                    <label for="Nil_Inggris">Nilai Bahasa Inggris: </label>
                    <input type="number" name="Nil_Inggris" min="0" max="100" placeholder="contoh: 90" required />
                </p>
                <p>
                    <label for="Nil_Indonesia">Nilai Bahasa Indonesia: </label>
                    <input type="number" name="Nil_Indonesia" min="0" max="100" placeholder="contoh: 95" required />
                </p>
                <p>
                    <input type="submit" value="Selanjutnya" name="submit_nilai" class="btn-primary" />
                </p>
            </fieldset>
        </form>
        <nav>
            <a href="index.php" class="btn"> &lt; Kembali</a>
        </nav>
    </div>
<?php include('footer.php'); ?>
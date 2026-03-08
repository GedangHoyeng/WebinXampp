<?php include("config.php"); ?>
<?php 
$page_title = "Pendaftaran Siswa Baru | SMK N 1 Coding";
include('header.php'); 
?>

    <div class="container">
        <header>
            <h3>Siswa yang sudah mendaftar</h3>
        </header>

        <nav>
            <a href="form-daftar.php" class="btn">[+] Tambah Baru</a>
            <a href="index.php" class="btn">Kembali ke Menu Utama</a>
        </nav>

        <br>

        <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Sekolah Asal</th>
                <th>Nilai MTK</th>
                <th>Nilai Inggris</th>
                <th>Nilai Indonesia</th>
                <th>Nama Orang Tua</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>

            <?php
            $sql = "SELECT 
                        s.ID_Siswa, 
                        s.Nama_Siswa, 
                        s.alamat, 
                        s.Jenis_Kelamin, 
                        s.agama, 
                        s.Sekolah_asal,
                        n.Nil_Mtk,
                        n.Nil_Inggris,
                        n.Nil_Indonesia,
                        o.Nama_Ortu
                    FROM 
                        tabel_siswa s
                    LEFT JOIN 
                        nilai_siswa n ON s.ID_Siswa = n.ID_Siswa
                    LEFT JOIN
                        orang_tua o ON s.ID_Ortu = o.ID_Ortu
                    ORDER BY s.ID_Siswa DESC";
            $query = mysqli_query($db, $sql);
            $nomor = 1; // variabel untuk nomor urut

            while($siswa = mysqli_fetch_array($query)){
                echo "<tr>";

                echo "<td>".$nomor."</td>";
                echo "<td>".$siswa['Nama_Siswa']."</td>";
                echo "<td>".$siswa['alamat']."</td>";
                echo "<td>".$siswa['Jenis_Kelamin']."</td>";
                echo "<td>".$siswa['agama']."</td>";
                echo "<td>".$siswa['Sekolah_asal']."</td>";
                echo "<td>".$siswa['Nil_Mtk']."</td>";
                echo "<td>".$siswa['Nil_Inggris']."</td>";
                echo "<td>".$siswa['Nil_Indonesia']."</td>";
                echo "<td>".$siswa['Nama_Ortu']."</td>";

                echo "<td>";
                echo "<a href='form-edit.php?id=".$siswa['ID_Siswa']."'>Edit</a> | ";
                echo "<a href='hapus.php?id=".$siswa['ID_Siswa']."' class='delete'>Hapus</a>";
                echo "</td>";

                echo "</tr>";
                $nomor++; // increment nomor urut
            }
            ?>

        </tbody>
        </table>

        <p class="total">Total: <?php echo mysqli_num_rows($query) ?></p>
    </div>
<?php include('footer.php'); ?>
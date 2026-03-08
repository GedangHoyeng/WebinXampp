<?php

include("config.php");

// cek apakah tombol simpan sudah diklik atau blum?
if(isset($_POST['simpan'])){

    // ambil data dari formulir
    $id_siswa = $_POST['ID_Siswa'];
    $nama_siswa = $_POST['Nama_Siswa'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['Jenis_Kelamin'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['Sekolah_asal'];

    // buat query update
    $sql = "UPDATE tabel_siswa SET Nama_Siswa='$nama_siswa', alamat='$alamat', Jenis_Kelamin='$jk', agama='$agama', Sekolah_asal='$sekolah' WHERE ID_Siswa=$id_siswa";
    $query = mysqli_query($db, $sql);

    // apakah query update berhasil?
    if( $query ) {
        // kalau berhasil alihkan ke halaman list-siswa.php
        header('Location: list-siswa.php');
    } else {
        // kalau gagal tampilkan pesan
        die("Gagal menyimpan perubahan...");
    }


} else {
    die("Akses dilarang...");
}

?>
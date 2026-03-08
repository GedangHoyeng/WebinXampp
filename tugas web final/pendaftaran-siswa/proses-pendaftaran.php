<?php

include("config.php");

// cek apakah tombol daftar sudah diklik atau blum?
if(isset($_POST['daftar'])){

    // ambil data dari formulir
    $nama_siswa = $_POST['Nama_Siswa'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['Jenis_Kelamin'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['Sekolah_asal'];

    // buat query
    $sql = "INSERT INTO tabel_siswa (Nama_Siswa, alamat, Jenis_Kelamin, agama, Sekolah_asal) VALUE ('$nama_siswa', '$alamat', '$jk', '$agama', '$sekolah')";
    $query = mysqli_query($db, $sql);

    // apakah query simpan berhasil?
    if( $query ) {
        // ambil ID_Siswa yang baru saja diinput
        $last_id_siswa = mysqli_insert_id($db);
        // kalau berhasil alihkan ke halaman form-nilai.php dengan ID_Siswa
        header('Location: form-nilai.php?id_siswa=' . $last_id_siswa);
    } else {
        // kalau gagal alihkan ke halaman indek.php dengan status=gagal
        header('Location: index.php?status=gagal');
    }


} else {
    die("Akses dilarang...");
}

?>
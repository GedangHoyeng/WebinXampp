<?php

include("config.php");

if(isset($_POST['submit_nilai'])){

    // ambil data dari formulir
    $id_siswa = $_POST['ID_Siswa'];
    $nil_mtk = $_POST['Nil_Mtk'];
    $nil_inggris = $_POST['Nil_Inggris'];
    $nil_indonesia = $_POST['Nil_Indonesia'];

    // buat query
    $sql = "INSERT INTO nilai_siswa (ID_Siswa, Nil_Mtk, Nil_Inggris, Nil_Indonesia) VALUE ('$id_siswa', '$nil_mtk', '$nil_inggris', '$nil_indonesia')";
    $query = mysqli_query($db, $sql);

    // apakah query simpan berhasil?
    if( $query ) {
        // kalau berhasil alihkan ke halaman form-orang-tua.php dengan ID_Siswa
        header('Location: form-orang-tua.php?id_siswa=' . $id_siswa);
    } else {
        // kalau gagal alihkan ke halaman indek.php dengan status=gagal
        header('Location: index.php?status=gagal_nilai');
    }

} else {
    die("Akses dilarang...");
}

?>
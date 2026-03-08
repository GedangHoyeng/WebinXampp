<?php

include("config.php");

if( isset($_GET['id']) ){

    // ambil id dari query string
    $id_siswa = $_GET['id'];

    // Ambil ID_Ortu dari tabel_siswa sebelum menghapus siswa
    $sql_get_id_ortu = "SELECT ID_Ortu FROM tabel_siswa WHERE ID_Siswa=$id_siswa";
    $query_get_id_ortu = mysqli_query($db, $sql_get_id_ortu);
    $siswa_data = mysqli_fetch_assoc($query_get_id_ortu);
    $id_ortu = $siswa_data['ID_Ortu'];

    // Hapus data nilai siswa
    $sql_delete_nilai = "DELETE FROM nilai_siswa WHERE ID_Siswa=$id_siswa";
    $query_delete_nilai = mysqli_query($db, $sql_delete_nilai);

    // Hapus data orang tua jika ada
    if ($id_ortu) {
        $sql_delete_ortu = "DELETE FROM orang_tua WHERE ID_Ortu=$id_ortu";
        $query_delete_ortu = mysqli_query($db, $sql_delete_ortu);
    }

    // buat query hapus siswa
    $sql_delete_siswa = "DELETE FROM tabel_siswa WHERE ID_Siswa=$id_siswa";
    $query_delete_siswa = mysqli_query($db, $sql_delete_siswa);

    // apakah query hapus berhasil?
    if( $query_delete_siswa ){
        header('Location: list-siswa.php');
    } else {
        die("gagal menghapus...");
    }

} else {
    die("akses dilarang...");
}

?>
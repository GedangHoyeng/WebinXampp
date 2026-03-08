<?php

include("config.php");

if(isset($_POST['submit_ortu'])){

    // ambil data dari formulir
    $id_siswa = $_POST['ID_Siswa'];
    $nama_ortu = $_POST['Nama_Ortu'];
    $alamat_ortu = $_POST['Alamat_Ortu'];
    $agama_ortu = $_POST['Agama_Ortu'];
    $jns_kelamin_ortu = $_POST['Jns_kelamin'];
    $no_hp_ortu = $_POST['No_hp_Ortu'];

    // buat query insert ke tabel orang_tua
    $sql_ortu = "INSERT INTO orang_tua (Nama_Ortu, Alamat_Ortu, Agama_Ortu, Jns_kelamin, No_hp_Ortu) VALUE ('$nama_ortu', '$alamat_ortu', '$agama_ortu', '$jns_kelamin_ortu', '$no_hp_ortu')";
    $query_ortu = mysqli_query($db, $sql_ortu);

    // apakah query simpan orang_tua berhasil?
    if( $query_ortu ) {
        // ambil ID_Ortu yang baru saja diinput
        $last_id_ortu = mysqli_insert_id($db);

        // update tabel_siswa dengan ID_Ortu
        $sql_update_siswa = "UPDATE tabel_siswa SET ID_Ortu = '$last_id_ortu' WHERE ID_Siswa = '$id_siswa'";
        $query_update_siswa = mysqli_query($db, $sql_update_siswa);

        if ($query_update_siswa) {
            // kalau berhasil alihkan ke halaman index.php dengan status=sukses
            header('Location: index.php?status=sukses');
        } else {
            // kalau gagal update tabel_siswa
            header('Location: index.php?status=gagal_update_siswa');
        }
    } else {
        // kalau gagal insert orang_tua
        header('Location: index.php?status=gagal_ortu');
    }

} else {
    die("Akses dilarang...");
}

?>
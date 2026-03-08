<?php

$server = 'localhost';
$user = 'root';
$password = '';
$database_name = 'pendaftaran_siswa';

$db = mysqli_connect($server, $user,$password, $database_name);

if (!$db) {
    die('Koneksi gagal : '. mysqli_connect_error());
}

?>
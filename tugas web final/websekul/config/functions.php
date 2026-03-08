<?php
// File: config/functions.php
// Fungsi-fungsi untuk mengambil data dari database

require_once 'database.php';

// Fungsi untuk mengambil pengaturan sekolah
function getSchoolSettings() {
    $conn = getConnection();
    if (!$conn) return []; // Return empty array if connection failed

    $query = "SELECT setting_key, setting_value FROM settings";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $settings = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
    return $settings;
}

// Fungsi untuk mengambil semua berita
function getAllNews() {
    $conn = getConnection();
    if (!$conn) return []; // Return empty array if connection failed

    $query = "SELECT * FROM news WHERE status = 'published' ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengambil berita terbaru
function getLatestNews($limit = 5) {
    $conn = getConnection();
    if (!$conn) return []; // Return empty array if connection failed

    $query = "SELECT * FROM news WHERE status = 'published' 
              ORDER BY created_at DESC LIMIT :limit";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengambil detail berita
function getNewsById($id) {
    $conn = getConnection();
    if (!$conn) return false; // Return false if connection failed

    $query = "SELECT * FROM news WHERE id = :id AND status = 'published'";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengambil data guru
function getAllTeachers() {
    $conn = getConnection();
    if (!$conn) return []; // Return empty array if connection failed

    $query = "SELECT * FROM teachers ORDER BY name ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengambil galeri
function getGalleryByCategory($category = null) {
    $conn = getConnection();
    if (!$conn) return []; // Return empty array if connection failed
    
    if($category) {
        $query = "SELECT * FROM gallery WHERE category = :category 
                  ORDER BY created_at DESC";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':category', $category);
    } else {
        $query = "SELECT * FROM gallery ORDER BY created_at DESC";
        $stmt = $conn->prepare($query);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk format tanggal Indonesia
function formatTanggal($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($date);
    $hari = date('d', $timestamp);
    $bulan_num = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    
    return $hari . ' ' . $bulan[$bulan_num] . ' ' . $tahun;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Penyimpanan Data</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .message { max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        a { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        a:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('db_connection.php');

if (isset($_POST['submit'])) {
    
    // Ambil semua data dari form dengan null coalescing operator untuk keamanan
    $nama_alat = $_POST['nama_alat'] ?? '';
    $merk = $_POST['merk'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $sub_kategori = $_POST['sub_kategori'] ?? '';
    $kondisi = $_POST['kondisi'] ?? '';
    $harga_per_hari = (float)($_POST['harga_per_hari'] ?? 0);
    $harga_per_minggu = (float)($_POST['harga_per_minggu'] ?? 0);
    $harga_per_bulan = (float)($_POST['harga_per_bulan'] ?? 0);
    $deposit = (float)($_POST['deposit'] ?? 0);
    $spesifikasi = $_POST['spesifikasi'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $ketersediaan = $_POST['ketersediaan'] ?? '';
    $lokasi = $_POST['lokasi'] ?? '';
    $minimal_sewa = $_POST['minimal_sewa'] ?? '';
    
    // Ubah array checkbox menjadi string yang dipisahkan koma
    $kelengkapan = isset($_POST['kelengkapan']) ? implode(', ', $_POST['kelengkapan']) : '';
    $syarat_khusus = isset($_POST['syarat_khusus']) ? implode(', ', $_POST['syarat_khusus']) : '';

    $sql = $conn->prepare(
        "INSERT INTO alat_musik (
            nama_alat, merk, kategori, sub_kategori, kondisi, 
            harga_per_hari, harga_per_minggu, harga_per_bulan, deposit, 
            kelengkapan, spesifikasi, deskripsi, ketersediaan, lokasi, 
            minimal_sewa, syarat_khusus
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    // Bind parameter: s = string, d = double (untuk angka desimal)
    $sql->bind_param(
        "sssssddddsssssss",
        $nama_alat, $merk, $kategori, $sub_kategori, $kondisi,
        $harga_per_hari, $harga_per_minggu, $harga_per_bulan, $deposit,
        $kelengkapan, $spesifikasi, $deskripsi, $ketersediaan, $lokasi,
        $minimal_sewa, $syarat_khusus
    );

    if ($sql->execute()) {
        echo "<div class='message success'><h1>Sukses!</h1><p>Data alat musik baru berhasil disimpan ke database.</p></div>";
    } else {
        echo "<div class='message error'><h1>Error!</h1><p>Terjadi kesalahan: " . htmlspecialchars($sql->error) . "</p></div>";
    }
    
    echo "<a href='index.php'>Kembali ke Form</a>";

    $sql->close();
    $conn->close();

} else {
    // Arahkan kembali ke index.php jika halaman ini diakses langsung
    header('Location: index.php');
    exit();
}
?>

</body>
</html>
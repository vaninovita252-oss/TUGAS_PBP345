<?php
require_once __DIR__ . "/database/koneksi.php";

// operasi update//
echo "===============================\n";
echo "       UPDATE HARGA BUAH       \n";
echo "===============================\n";

// Input ID Buah yang ingin dicari
$id = readline("Masukkan ID buah yang ingin diupdate: ");

try {
    // 1. Cek data buah berdasarkan ID
    $check = $pdo->prepare("SELECT * FROM buah WHERE id = :id");
    $check->execute([':id' => $id]);
    $buah = $check->fetch();

    // Jika data tidak ditemukan
    if (!$buah) {
        echo "Buah dengan ID $id tidak ditemukan.\n";
        exit;
    }

    // Tampilkan info buah yang ditemukan (Nama dan Warna)
    echo "Buah ditemukan: " . $buah['nama_buah'] . " (" . $buah['warna'] . ")\n";
    echo "Harga saat ini: Rp " . number_format($buah['harga'], 0, ',', '.') . "\n";

    // 2. Input harga baru
    $hargaBaru = readline("Masukkan harga baru: ");

    // 3. Update harga ke database
    $stmt = $pdo->prepare("
        UPDATE buah
        SET harga = :harga
        WHERE id = :id
    ");

    $stmt->execute([
        ':harga' => (int)$hargaBaru, // Memastikan input dikonversi ke integer
        ':id'    => $id
    ]);

    echo "Sukses! Harga " . $buah['nama_buah'] . " berhasil diupdate.\n";

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}
?>
<?php
// Hubungkan ke file koneksi
require_once __DIR__ . "/database/koneksi.php";

echo "==========================================================\n";
echo "                DAFTAR INVENTARIS BUAH                   \n";
echo "==========================================================\n";
echo sprintf("%-5s | %-15s | %-10s | %-10s\n", "ID", "Nama Buah", "Warna", "Harga");
echo "----------------------------------------------------------\n";

try {
    // Query untuk mengambil semua data buah
    $query = $pdo->query("SELECT * FROM buah ORDER BY id ASC");
    $semuaBuah = $query->fetchAll(PDO::FETCH_ASSOC);

    if (count($semuaBuah) > 0) {
        foreach ($semuaBuah as $buah) {
            echo sprintf(
                "%-5s | %-15s | %-10s | Rp %-10s\n",
                $buah['id'],
                $buah['nama_buah'],
                $buah['warna'],
                number_format($buah['harga'], 0, ',', '.')
            );
        }
    } else {
        echo "            Data buah masih kosong.               \n";
    }

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}

echo "----------------------------------------------------------\n";
echo "Total: " . count($semuaBuah) . " jenis buah.\n";
?>
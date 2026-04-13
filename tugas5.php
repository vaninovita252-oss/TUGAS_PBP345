<?php
require_once __DIR__ . "/database/koneksi.php";

$message = "";

// --- LOGIKA UPDATE (Dijalankan jika tombol Update diklik) ---
if (isset($_POST['update_harga'])) {
    $id = $_POST['id_buah'];
    $hargaBaru = $_POST['harga_baru'];

    try {
        $stmt = $pdo->prepare("UPDATE buah SET harga = :harga WHERE id = :id");
        $stmt->execute([
            ':harga' => (int)$hargaBaru,
            ':id'    => $id
        ]);
        
        if ($stmt->rowCount() > 0) {
            $message = "<div style='color: green;'>Sukses! Harga buah ID $id berhasil diperbarui.</div>";
        } else {
            $message = "<div style='color: orange;'>ID tidak ditemukan atau harga tetap sama.</div>";
        }
    } catch (PDOException $e) {
        $message = "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
    }
}

// --- LOGIKA SHOW (Mengambil data untuk ditampilkan di tabel) ---
try {
    $query = $pdo->query("SELECT * FROM buah ORDER BY id ASC");
    $semuaBuah = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Buah</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 30px; }
        table, th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); width: 300px; }
        input { width: 90%; padding: 8px; margin: 10px 0; display: block; }
        button { background: #4CAF50; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; }
        button:hover { background: #45a049; }
    </style>
</head>
<body>

    <h2>Daftar Inventaris Buah</h2>
    
    <?php echo $message; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Buah</th>
                <th>Warna</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($semuaBuah) > 0): ?>
                <?php foreach ($semuaBuah as $buah): ?>
                <tr>
                    <td><?= $buah['id'] ?></td>
                    <td><?= $buah['nama_buah'] ?></td>
                    <td><?= $buah['warna'] ?></td>
                    <td>Rp <?= number_format($buah['harga'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">Data kosong.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>

    <div class="form-container">
        <h3>Update Harga Buah</h3>
        <form method="POST" action="">
            <label>ID Buah:</label>
            <input type="number" name="id_buah" required placeholder="Contoh: 1">
            
            <label>Harga Baru:</label>
            <input type="number" name="harga_baru" required placeholder="Contoh: 15000">
            
            <button type="submit" name="update_harga">Update Harga</button>
        </form>
    </div>

</body>
</html>
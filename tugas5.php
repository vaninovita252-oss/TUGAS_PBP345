<?php
$host = 'localhost';
$db   = 'PBP2026';
$user = 'root';
$pass = ''; // Sesuaikan dengan hasil coba-coba tadi (kosong atau 'password_baru')

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Mengambil semua data user
    $stmt = $pdo->query("SELECT * FROM user");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User PBP 2026</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .status-aktif { color: green; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Daftar User Database PBP 2026</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Email</th>
                <th>Status</th>
                <th>Dibuat Pada</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) > 0): ?>
                <?php $no = 1; foreach ($users as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td class="status-aktif"><?= $row['status'] == 10 ? 'Aktif' : $row['status']; ?></td>
                    <td><?= date('d-m-Y H:i', $row['created_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Data kosong. Silakan jalankan cli_create dulu.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
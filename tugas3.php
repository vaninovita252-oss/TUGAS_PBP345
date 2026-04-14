<?php 
// 1. Inisialisasi Array
$arrString = ['biologi dasar', 'kimia dasar', 'kalkulus', 'fisika'];

// 2. Mengecek apakah ini array
if (is_array($arrString)) {
    echo "Ini adalah array nama mata kuliah\n\n";
}

// 3. Menghitung jumlah isi array
$panjangArr = count($arrString);
echo "Jumlah mata kuliah: $panjangArr\n\n";

// 4. Bagian sebelum diurutkan
echo "Sebelum sort: " . implode(" ", $arrString) . "\n";

// 5. Mengurutkan array (sort)
sort($arrString);
echo "Setelah sort: " . implode(" ", $arrString) . "\n";

// 6. Mengacak array (shuffle)
shuffle($arrString);
echo "Setelah shuffle: " . implode(" ", $arrString) . "\n\n";

// 7. Bagian String (Kalimat spesifik yang kamu minta)
$judulBuku = $arrString[0];
$sub = substr($judulBuku, 0, 3);
echo "Judul terpilih: $judulBuku \n";
echo "Potongan teks: $sub \n";
?>
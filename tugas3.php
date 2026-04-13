<?php
// Membuat array buah
$arrString = ["Apel", "Mangga", "Jeruk", "Pisang", "Anggur"];

// Mengecek apakah variabel adalah array
if (is_array($arrString)) {
    echo "Ini adalah array nama buah\n\n";
}


$total = count($arrString);
echo "Jumlah buah: $total \n\n";

$contoh = $arrString[0];
$sub = substr($contoh, 0, 3);
echo "nama buah pertama: $contoh \n";
echo "3 huruf pertama: $sub \n\n";

/// Sebelum sort
echo "Sebelum sort: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}

// sort()
sort($arrString);
echo "\nSetelah sort: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}

// shuffle()
shuffle($arrString);
echo "\nSetelah shuffle: ";
for ($i = 0; $i < count($arrString); $i++) {
    echo $arrString[$i] . " ";
}

?>
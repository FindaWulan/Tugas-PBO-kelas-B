<?php
require_once "program.php";

$list = new MyList();
$list->add("Apel");
$list->add("Jeruk");
$list->add("Pisang");
$list->add("Mangga");
$list->add("Semangka");
$list->add("Pepaya");
$list->remove("Jeruk");
$list->remove("Mangga");

$queue = new MyQueue();
$queue->add("Antrian 1");
$queue->add("Antrian 2");
$queue->add("Antrian 3");
$queue->add("Antrian 4");
$queue->add("Antrian 5");
$queue->remove();
$queue->remove();

// Hash
$hash = new MyHash();
$hash->add([
    "nama" => "Finda Wulan",
    "kelas" => "Kelas B",
    "hobi" => "Nyanyi",
    "kampus" => "Unsoed"
]);
$hash->remove("hobi");
$hash->add(["alamat" => "bekasi", "angkatan" => 2024, "prodi" => "Teknik Komputer"]);

// ==============================
// OUTPUT KE TERMINAL
// ==============================
echo "==== LIST (Daftar Buah) ====\n";
foreach ($list->getAll() as $item) {
    echo "- $item\n";
}

echo "\n==== QUEUE (Antrian) ====\n";
foreach ($queue->getAll() as $item) {
    echo "- $item\n";
}

echo "\n==== HASH / MAP (Data Mahasiswa) ====\n";
foreach ($hash->getAll() as $key => $value) {
    echo "$key : $value\n";
}
?>
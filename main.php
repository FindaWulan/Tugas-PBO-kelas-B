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
$list->remove("Pisang");

$queue = new MyQueue();
$queue->add("Antrian 1");
$queue->add("Antrian 2");
$queue->add("Antrian 3");
$queue->add("Antrian 4");
$queue->add("Antrian 5");
$queue->remove();
$queue->remove();

$hash = new MyHash();
$hash->add([
    "nama" => "Finda Wulan",
    "kelas" => "Kelas B",
    "hobi" => "Nyanyi",
    "kampus" => "Unsoed"
]);
$hash->remove("hobi"); // ini akan beneran hapus
$hash->add([
    "alamat" => "Bekasi",
    "angkatan" => 2024,
    "prodi" => "Teknik Komputer"
]);

echo " LIST (Daftar Buah)\n";
foreach ($list->getAll() as $item) {
    echo "- $item\n";
}

echo "\nQUEUE (Antrian) \n";
foreach ($queue->getAll() as $item) {
    echo "- $item\n";
}

echo "\n(Data Mahasiswa)\n";
foreach ($hash->getAll() as $key => $value) {
    echo "$key : $value\n";
}
?>

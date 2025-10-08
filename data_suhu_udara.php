<?php
$suhuUdara = [29,35,38,31,34,36,39,33,34,40,35,32,37,34,31,36,33,39,30,33,41];

$rata = array_sum($suhuUdara) / count($suhuUdara);
echo "Rata-rata suhu adalah " . number_format($rata, 1) . "<br>";

sort($suhuUdara);
$suhuRendah = array_slice($suhuUdara, 0, 5);
echo "5 suhu paling rendah adalah " . implode(", ", $suhuRendah) . "<br>";

rsort($suhuUdara);
$suhuTinggi = array_slice($suhuUdara, 0, 5);
echo "5 suhu paling tinggi adalah " . implode(", ", $suhuTinggi) . "<br>";
?>

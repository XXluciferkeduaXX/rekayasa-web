<?php
// encode
$mahasiswa = array(
    "nama" => "ijan",
    "nim" => "g.231.23.0058",
    "jurusan" => "Teknik Informatika"
);

$jsonData = json_encode($mahasiswa);

echo "<h3>Encode (Array + JSON):</H3>";
echo $jsonData;
echo "<hr>";


$jsonString = '{"nama":"ijan","nim":"g.231.23.0058","jurusan":"Teknik Informatika"}';

// decode ke object
$obj = json_decode($jsonString);

// decode ke array
$arr = json_decode($jsonString, true);

echo "<h3>Decode ke PHP Object:</h3>";
echo "Nama: " . $obj->nama . "<br>";
echo "Nim: " . $obj->nim . "<br>"; 
echo "Jurusan: " . $obj->jurusan . "<br>";
echo "<hr>";

echo "<h3>Decode PHP Array:</h3>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Nim: " . $arr["nim"] . "<br>"; 
echo "Jurusan: " . $arr["jurusan"] . "<br>"; 
?>
<?php

$chuoi = "PHP";

$ketQua1 = str_pad($chuoi, 10, "*", STR_PAD_RIGHT);
$ketQua2 = str_pad($chuoi, 10, "*", STR_PAD_LEFT);

echo "Thêm vào cuối: $ketQua1 <br>";
echo "Thêm vào đầu: $ketQua2";

?>
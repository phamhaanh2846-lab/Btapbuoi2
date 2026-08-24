<?php

$chuoi = "Hello@World#2026!";

$ketQua = preg_replace("/[^a-zA-Z0-9]/", "*", $chuoi);

echo "Chuỗi ban đầu: $chuoi <br>";
echo "Sau khi thay thế: $ketQua";

?>
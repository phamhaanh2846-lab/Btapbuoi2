<?php

$chuoi = "Hello World";
$chuoiCon = "World";

$viTri = strpos($chuoi, $chuoiCon);

if ($viTri !== false) {
    echo "Tìm thấy chuỗi con ở vị trí: $viTri";
} else {
    echo "Không tìm thấy chuỗi con";
}

?>
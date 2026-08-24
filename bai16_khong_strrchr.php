<?php

$chuoi = "Hello World";
$chuoiCon = "World";

$doDai = strlen($chuoiCon);

if (substr($chuoi, -$doDai) === $chuoiCon) {
    echo "Chuỗi kết thúc bằng '$chuoiCon'";
} else {
    echo "Chuỗi không kết thúc bằng '$chuoiCon'";
}

?>
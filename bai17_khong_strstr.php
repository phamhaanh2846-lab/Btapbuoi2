<?php

$chuoi = "I am learning PHP";
$chuoiCon = "PHP";

if (strpos($chuoi, $chuoiCon) !== false) {
    echo "Chuỗi có chứa '$chuoiCon'";
} else {
    echo "Chuỗi không chứa '$chuoiCon'";
}

?>
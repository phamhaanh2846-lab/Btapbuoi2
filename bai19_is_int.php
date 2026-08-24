<?php

$chuoi = "123";

$so = filter_var($chuoi, FILTER_VALIDATE_INT);

if ($so !== false && is_int($so)) {
    echo "'$chuoi' là số nguyên";
} else {
    echo "'$chuoi' không phải là số nguyên";
}

?>
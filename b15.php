<?php
$str = "PHP";
// Thêm dấu sao vào hai bên để tổng chiều dài chuỗi là 7
$paddedStr = str_pad($str, 7, "*", STR_PAD_BOTH);
echo "Chuỗi sau khi thêm: " . $paddedStr;
?>
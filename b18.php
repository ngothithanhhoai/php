<?php
$str = "Hello! World_2026#@";
// Thay thế mọi ký tự không phải chữ cái (a-z, A-Z) hoặc số (0-9) bằng dấu gạch ngang (-)
$newStr = preg_replace("/[^a-zA-Z0-9]/", "-", $str);
echo "Chuỗi sau khi thay thế: " . $newStr;
?>
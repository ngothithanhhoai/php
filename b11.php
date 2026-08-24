<?php
// ltrim mặc định xóa khoảng trắng hoặc các ký tự chỉ định ở bên trái
$str = "xHello World";
$newStr = ltrim($str, 'x'); 
echo "Chuỗi sau khi loại bỏ ký tự đầu: " . $newStr;
?>
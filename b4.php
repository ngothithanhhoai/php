<?php
$str = "Chào mừng bạn đến với PHP!";
$position = strpos($str, "PHP");
if ($position !== false) {
    echo "Tìm thấy chuỗi tại vị trí: " . $position;
} else {
    echo "Không tìm thấy chuỗi.";
}
?>
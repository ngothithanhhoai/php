<?php
$str = "Lập trình web với PHP";
$prefix = "Lập trình";
// So sánh n ký tự đầu tiên (n = độ dài của $prefix)
if (strncmp($str, $prefix, strlen($prefix)) === 0) {
    echo "Chuỗi bắt đầu bằng '$prefix'";
} else {
    echo "Chuỗi không bắt đầu bằng '$prefix'";
}
?>
<?php
$str = "document.pdf";
// strrchr tìm lần xuất hiện cuối cùng và trả về phần đuôi
if (strrchr($str, ".pdf") === ".pdf") {
    echo "Chuỗi kết thúc bằng .pdf";
} else {
    echo "Chuỗi không kết thúc bằng .pdf";
}
?>
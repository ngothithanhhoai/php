<?php
$str = "hocphp@gmail.com";
if (strstr($str, "@") !== false) {
    echo "Chuỗi có chứa ký tự '@'";
} else {
    echo "Chuỗi không chứa ký tự '@'";
}
?>
<?php
$email = "test@example.com";
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email hợp lệ!";
} else {
    echo "Email không hợp lệ!";
}
?>
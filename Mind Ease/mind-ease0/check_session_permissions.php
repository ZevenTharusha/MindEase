<?php
$sessionPath = 'C:/xampp/tmp';
if (!is_writable($sessionPath)) {
    echo "Session path '{$sessionPath}' is not writable.";
} else {
    echo "Session path '{$sessionPath}' is writable.";
}
?>

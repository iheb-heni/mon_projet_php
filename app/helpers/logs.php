<?php
function logError($message) {
    $file = __DIR__ . '/../../storage/logs/error.log';
    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0777, true);
    }
    file_put_contents($file, date('Y-m-d H:i:s') . " - $message\n", FILE_APPEND);
}
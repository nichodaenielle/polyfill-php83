<?php
// Run once: http://127.0.0.1:8000/clear-views.php
// Delete this file after running.
$dir = dirname(__DIR__) . '/storage/framework/views/';
$deleted = 0;
foreach (glob($dir . '*.php') as $file) {
    unlink($file);
    $deleted++;
}
echo "Deleted $deleted compiled view files. You can now delete this file.";

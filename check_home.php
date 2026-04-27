<?php
$content = file_get_contents('resources/views/home.blade.php');
$lines = explode("\n", $content);
echo 'Total lines: ' . count($lines) . "\n";
for ($i = 405; $i <= 415; $i++) {
    echo ($i+1) . ': ' . $lines[$i] . "\n";
}


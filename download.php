<?php
// Vulnerability 4: Path Traversal
$file = $_GET['file'] ?? 'welcome.txt';
$path = __DIR__ . '/files/' . $file;

if (file_exists($path)) {
    header('Content-Type: text/plain');
    readfile($path);
} else {
    echo "File not found.";
}

<?php
// Vulnerability 2: Reflected Cross-Site Scripting (XSS)
$name = $_GET['name'] ?? 'guest';
echo "<h1>Hello, " . $name . "!</h1>";

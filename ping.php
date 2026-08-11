<?php
// Vulnerability 3: OS Command Injection
$host = $_GET['host'] ?? 'localhost';
$output = shell_exec("ping -c 1 " . $host);
echo "<pre>$output</pre>";

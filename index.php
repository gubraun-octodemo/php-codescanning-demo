<?php
?>
<!DOCTYPE html>
<html>
<head><title>PHP Code Scanning Demo</title></head>
<body>
<h1>Deliberately Vulnerable PHP Demo</h1>
<ul>
    <li><a href="greet.php?name=World">greet.php</a> (XSS)</li>
    <li><a href="ping.php?host=127.0.0.1">ping.php</a> (Command Injection)</li>
    <li><a href="download.php?file=welcome.txt">download.php</a> (Path Traversal)</li>
    <li>login.php (SQL Injection) - POST username/password</li>
    <li><a href="prefs.php">prefs.php</a> (Insecure Deserialization)</li>
</ul>
</body>
</html>

<?php
// Vulnerability 5: Hardcoded credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'SuperSecret123!');
define('DB_NAME', 'demo');

function get_db() {
    return new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
}

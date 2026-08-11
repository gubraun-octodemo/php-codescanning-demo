<?php
// Vulnerability 6: Insecure Deserialization (PHP Object Injection)
// Untrusted input passed directly to unserialize() can instantiate arbitrary
// objects and trigger magic methods (__wakeup/__destruct), leading to RCE
// or other attacks depending on classes available in the codebase.
$data = $_COOKIE['prefs'] ?? '';

if ($data !== '') {
    $prefs = unserialize($data);
    echo "Preferences loaded: " . print_r($prefs, true);
} else {
    echo "No preferences set.";
}

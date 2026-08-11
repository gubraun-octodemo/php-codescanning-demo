# php-codescanning-demo

⚠️ **Deliberately vulnerable PHP application.** For demoing GitHub Code Scanning (CodeQL) only.
Do not deploy this anywhere reachable, and do not use any of this code as reference.

## Vulnerabilities included

1. **SQL Injection** — `login.php` builds a query by concatenating raw `$_POST` input.
2. **Reflected XSS** — `greet.php` echoes `$_GET['name']` directly into HTML.
3. **OS Command Injection** — `ping.php` passes `$_GET['host']` to `shell_exec`.
4. **Path Traversal** — `download.php` reads a file from `$_GET['file']` without sanitization.
5. **Hardcoded Credentials** — `config.php` contains a hardcoded DB password.
6. **Insecure Deserialization** — `prefs.php` calls `unserialize()` on a user-controlled cookie value.

## Setup

```
composer install # none required, pure PHP
php -S localhost:8000
```

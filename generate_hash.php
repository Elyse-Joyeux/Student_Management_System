<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This password utility is only available from the command line.\n");
}

$password = $argv[1] ?? '';

if ($password === '') {
    fwrite(STDERR, "Usage: php generate_hash.php \"YourStrongPassword\"\n");
    exit(1);
}

if (strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters.\n");
    exit(1);
}

echo password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]) . PHP_EOL;

<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Run setup.php from the command line.\n");
}

function env_value(string $key, string $fallback = ''): string {
    $value = getenv($key);
    return $value === false || $value === '' ? $fallback : $value;
}

function prompt(string $label, bool $required = true): string {
    fwrite(STDOUT, $label);
    $value = trim((string) fgets(STDIN));
    if ($required && $value === '') {
        fwrite(STDERR, "This value is required.\n");
        exit(1);
    }
    return $value;
}

$envFile = __DIR__ . DIRECTORY_SEPARATOR . '.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if (getenv($key) === false) {
            putenv("$key=" . trim($value, " \t\n\r\0\x0B\"'"));
        }
    }
}

$host = env_value('SMS_DB_HOST', 'localhost');
$port = (int) env_value('SMS_DB_PORT', '3306');
$user = env_value('SMS_DB_USER', 'root');
$pass = env_value('SMS_DB_PASS');
$dbName = env_value('SMS_DB_NAME', 'userSignUp');
$adminEmail = env_value('SMS_ADMIN_EMAIL');
$adminPassword = env_value('SMS_ADMIN_PASSWORD');

$adminEmail = $adminEmail ?: prompt('Admin email: ');
$adminPassword = $adminPassword ?: prompt('Admin password (12+ characters): ');

if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Invalid admin email.\n");
    exit(1);
}
if (strlen($adminPassword) < 12) {
    fwrite(STDERR, "Admin password must be at least 12 characters.\n");
    exit(1);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $server = new mysqli($host, $user, $pass, '', $port);
    $server->set_charset('utf8mb4');

    $safeDbName = str_replace('`', '``', $dbName);
    $server->query("CREATE DATABASE IF NOT EXISTS `{$safeDbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $server->select_db($dbName);

    $sql = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'Super_Dashboard' . DIRECTORY_SEPARATOR . 'setup_admin.sql');
    if ($sql === false) throw new RuntimeException('Could not read setup_admin.sql');

    $sql = preg_replace('/^CREATE DATABASE IF NOT EXISTS.*$/mi', '', $sql);
    $sql = preg_replace('/^USE\s+[^\s;]+;/mi', '', $sql);

    if (!$server->multi_query($sql)) throw new RuntimeException('Database setup failed.');
    do {
        if ($result = $server->store_result()) $result->free();
    } while ($server->more_results() && $server->next_result());

    $hash = password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $server->prepare(
        "INSERT INTO admin (username, email, password)
         VALUES ('admin', ?, ?)
         ON DUPLICATE KEY UPDATE username = VALUES(username), password = VALUES(password)"
    );
    $stmt->bind_param('ss', $adminEmail, $hash);
    $stmt->execute();
    $stmt->close();
    $server->close();

    echo "Database and admin account created successfully.\n";
    echo "Do not store this password in .env after setup.\n";
} catch (Throwable $error) {
    fwrite(STDERR, "Setup failed: " . $error->getMessage() . "\n");
    exit(1);
}

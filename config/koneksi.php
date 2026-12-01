<?php
/**
 * Konfigurasi koneksi database.
 */

date_default_timezone_set('Asia/Jakarta');

$env_file = dirname(__DIR__) . '/.env';
if (is_file($env_file)) {
    $env_lines = file($env_file, FILE_IGNORE_NEW_LINES);
    if ($env_lines === false) {
        error_log('Unable to read .env file.');
        die('Application configuration could not be loaded.');
    }

    foreach ($env_lines as $line_number => $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            throw new RuntimeException('Invalid .env entry on line ' . ($line_number + 1));
        }

        $name = trim(substr($line, 0, $separator));
        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/i', $name)) {
            throw new RuntimeException('Invalid .env variable name on line ' . ($line_number + 1));
        }

        $value = trim(substr($line, $separator + 1));
        $value_length = strlen($value);
        if (
            $value_length >= 2 &&
            (($value[0] === '"' && $value[$value_length - 1] === '"') ||
                ($value[0] === "'" && $value[$value_length - 1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        if (getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

$app_env = getenv('APP_ENV');
$app_env = $app_env === false || $app_env === '' ? 'development' : strtolower($app_env);
$is_production = $app_env === 'production';

if ($is_production) {
    error_reporting(0);
    ini_set('display_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

$required_settings = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
$missing_settings = [];
foreach ($required_settings as $setting) {
    if (getenv($setting) === false) {
        $missing_settings[] = $setting;
    }
}

if ($missing_settings) {
    error_log('Missing database environment settings: ' . implode(', ', $missing_settings));
    die($is_production
        ? 'Application configuration error.'
        : 'Set the required DB_* values in the .env file or server environment.');
}

$db_host = getenv('DB_HOST');
$db_name = getenv('DB_NAME');
$db_user = getenv('DB_USER');
$db_password = getenv('DB_PASSWORD');
$db_port_value = getenv('DB_PORT');
$db_port = $db_port_value === false || $db_port_value === ''
    ? 3306
    : filter_var($db_port_value, FILTER_VALIDATE_INT);

if ($db_port === false || $db_port < 1 || $db_port > 65535) {
    error_log('Invalid DB_PORT setting.');
    die($is_production ? 'Application configuration error.' : 'DB_PORT must be between 1 and 65535.');
}

$conn = mysqli_connect($db_host, $db_user, $db_password, $db_name, $db_port);
if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    die($is_production
        ? 'Database connection failed. Please try again later.'
        : 'Database connection failed. Check the DB_* settings.');
}

if (!mysqli_set_charset($conn, 'utf8mb4')) {
    error_log('Failed to set database charset: ' . mysqli_error($conn));
    die($is_production ? 'Database connection failed.' : 'Failed to configure the database charset.');
}

mysqli_query($conn, "SET time_zone = '+07:00'");

function escape($string)
{
    global $conn;
    return mysqli_real_escape_string($conn, trim((string)$string));
}

function alert($type, $message)
{
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

function tgl_indo($date)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecah = explode('-', $date);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

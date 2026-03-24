<?php
// ============================================================
// config/Env.php
// Chapter 1.6  - Variables: load from .env file
// Chapter 1.9  - Constants: available via $_ENV after loading
// Chapter 3.2  - Read from Files (reads the .env file)
// Chapter 2.5  - foreach loop over each line
// Chapter 2.1  - Conditionals to skip comments and blank lines
// ============================================================

class Env {

    // Track whether we already loaded (avoid loading twice)
    private static bool $loaded = false;

    // -------------------------------------------------------
    // Load the .env file into $_ENV superglobal
    // Chapter 3.2 - Read from Files using file() function
    // -------------------------------------------------------
    public static function load(string $path): void {

        // Don't load twice
        if (self::$loaded) return;

        // Chapter 2.1 - Conditional: check the file exists
        if (!file_exists($path)) {
            die(".env file not found at: " . $path);
        }

        // Chapter 3.2 - file() reads each line into an array
        // FILE_IGNORE_NEW_LINES  → strips \n from each line
        // FILE_SKIP_EMPTY_LINES  → ignores blank lines
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        // Chapter 2.5 - foreach loop over every line in the file
        foreach ($lines as $line) {

            // Chapter 1.7 - Manipulate Strings: trim whitespace
            $line = trim($line);

            // Chapter 2.1 - Skip comment lines starting with #
            if (strpos($line, '#') === 0) continue;

            // Chapter 2.1 - Skip lines without an = sign
            if (strpos($line, '=') === false) continue;

            // Chapter 1.7 - Split "KEY=VALUE" into two parts
            // explode with limit 2 handles values that contain =
            [$key, $value] = explode('=', $line, 2);

            $key   = trim($key);
            $value = trim($value);

            // Remove surrounding quotes from value if present
            // e.g. DB_PASS="my secret" → my secret
            $value = trim($value, '"\'');

            // Store in PHP superglobal $_ENV
            $_ENV[$key] = $value;

            // Also put into putenv so getenv() works too
            putenv("$key=$value");
        }

        self::$loaded = true;
    }

    // -------------------------------------------------------
    // Get a value from $_ENV with an optional default
    // Chapter 2.1 - Conditional: return default if not found
    // -------------------------------------------------------
    public static function get(string $key, string $default = ''): string {
        return $_ENV[$key] ?? $default;
    }

    // -------------------------------------------------------
    // Get value as integer (for ports, sizes, etc.)
    // Chapter 1.8 - Manipulate Numbers
    // -------------------------------------------------------
    public static function getInt(string $key, int $default = 0): int {
        return isset($_ENV[$key]) ? (int) $_ENV[$key] : $default;
    }

    // -------------------------------------------------------
    // Get value as boolean (for APP_DEBUG=true etc.)
    // Chapter 1.8 - Manipulate Numbers / booleans
    // -------------------------------------------------------
    public static function getBool(string $key, bool $default = false): bool {
        if (!isset($_ENV[$key])) return $default;
        // Chapter 1.7 - strtolower() string comparison
        return in_array(strtolower($_ENV[$key]), ['true', '1', 'yes', 'on']);
    }
}
?>

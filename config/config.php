<?php
/*
 * Shared bootstrap: database connection (from env), session, helpers.
 * Every page includes this file once (include_once).
 */

if (!defined('PB_BOOTSTRAPPED')) {
    define('PB_BOOTSTRAPPED', true);

    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);

    // Public prefix (e.g. /demo/progress_business), no trailing slash; empty at root.
    $bp = rtrim((string) getenv('BASE_PATH'), '/');
    if ($bp !== '' && $bp[0] !== '/') {
        $bp = '/' . $bp;
    }
    define('BASE_PATH', $bp);

    function pb_is_https(): bool
    {
        $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
        if ($proto !== '') {
            return strtolower(trim(explode(',', $proto)[0])) === 'https';
        }
        $app = (string) getenv('APP_URL');
        if ($app !== '') {
            return str_starts_with($app, 'https://');
        }
        return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }

    /** Absolute path (with prefix) for an app-relative path like "admin/index.php". */
    function url(string $path = ''): string
    {
        return BASE_PATH . '/' . ltrim($path, '/');
    }

    /** Redirect to an app-relative path and stop. */
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    /** HTML-escape. */
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** UTF-8 safe excerpt, escaped. */
    function excerpt($text, int $len): string
    {
        return e(mb_substr((string) $text, 0, $len, 'UTF-8'));
    }

    /**
     * Validate an uploaded image and move it into $dir with a random name.
     * Returns the stored file name or null when nothing/invalid was uploaded.
     */
    function store_uploaded_image(string $field, string $dir): ?string
    {
        if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $tmp = $_FILES[$field]['tmp_name'];
        if (!is_uploaded_file($tmp) || filesize($tmp) > 2 * 1024 * 1024) {
            return null;
        }
        $info = @getimagesize($tmp);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        if ($info === false || !isset($types[$info[2]])) {
            return null;
        }
        $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
        if (!move_uploaded_file($tmp, rtrim($dir, '/') . '/' . $name)) {
            return null;
        }
        return $name;
    }

    /** Per-session token for the public forms that change data (comments). */
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_site'])) {
            $_SESSION['csrf_site'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf_site'];
    }

    function csrf_valid(): bool
    {
        return !empty($_SESSION['csrf_site'])
            && hash_equals($_SESSION['csrf_site'], (string) ($_POST['token'] ?? ''));
    }

    /** One-shot message shown on the next page ("success" | "error" | "info"). */
    function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    function take_flash(): ?array
    {
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return is_array($f) ? $f : null;
    }

    /** Only allow app-relative page links such as "news_detail.php?id_news=3" as a return target. */
    function safe_next($next): string
    {
        $next = (string) $next;
        return preg_match('~^[a-z_]+\.php(\?[A-Za-z0-9_=&%.\-]*)?$~', $next) ? $next : 'index.php';
    }

    /** Date like "26 Mar 2014". */
    function nice_date($value): string
    {
        $t = strtotime((string) $value);
        return $t ? date('j M Y', $t) : '';
    }

    // Session: own cookie name and path so sibling demos on the same host don't clash.
    if (session_status() === PHP_SESSION_NONE) {
        session_name('PBSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => BASE_PATH === '' ? '/' : BASE_PATH . '/',
            'secure' => pb_is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $koneksi = new mysqli(
            getenv('DB_HOST') ?: 'mysql',
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASSWORD') ?: '',
            getenv('DB_NAME') ?: 'progress_business',
            (int) (getenv('DB_PORT') ?: 3306)
        );
        $koneksi->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $ex) {
        error_log('DB connection failed: ' . $ex->getMessage());
        http_response_code(503);
        exit('Database unavailable, please try again later.');
    }
}

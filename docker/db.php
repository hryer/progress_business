<?php
/*
 * Database seeding helper (CLI only).
 *   php db.php init   -> import the demo dump if the database has no tables
 *   php db.php reset  -> drop every table and re-import the demo dump
 */
if (PHP_SAPI !== 'cli') {
    exit(1);
}
$mode = $argv[1] ?? 'init';
$dump = '/opt/app/seed.sql';
$name = getenv('DB_NAME') ?: 'progress_business';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = null;
for ($i = 1; $i <= 30; $i++) {
    try {
        $db = new mysqli(getenv('DB_HOST') ?: 'mysql', getenv('DB_USER') ?: 'root',
            getenv('DB_PASSWORD') ?: '', $name, (int) (getenv('DB_PORT') ?: 3306));
        break;
    } catch (mysqli_sql_exception $e) {
        fwrite(STDERR, "db: waiting for database ($i/30): {$e->getMessage()}\n");
        sleep(2);
    }
}
if (!$db) {
    fwrite(STDERR, "db: database not reachable, giving up\n");
    exit(1);
}
$db->set_charset('utf8mb4');

$tables = $db->query('SHOW TABLES')->fetch_all();
if ($mode === 'init' && count($tables) > 0) {
    fwrite(STDERR, "db: database already has tables, skipping import\n");
    exit(0);
}
if ($mode === 'reset') {
    $db->query('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($tables as $t) {
        $db->query('DROP TABLE IF EXISTS `' . str_replace('`', '``', $t[0]) . '`');
    }
    $db->query('SET FOREIGN_KEY_CHECKS = 1');
}

$db->multi_query(file_get_contents($dump));
do {
    if ($r = $db->store_result()) {
        $r->free();
    }
} while ($db->more_results() && $db->next_result());

fwrite(STDERR, "db: demo data imported\n");

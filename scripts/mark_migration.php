<?php
if ($argc < 2) {
    echo "Usage: php mark_migration.php <migration_name_without_php>\n";
    echo "Example: php mark_migration.php 2026_05_25_120319_create_prayer_requests_table\n";
    exit(1);
}
$name = $argv[1];
$envFile = __DIR__.'/../.env';
function env($k,$d=''){
    global $envFile;
    if(file_exists($envFile)){
        $lines = file($envFile, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES);
        foreach($lines as $l){
            if(str_starts_with(trim($l),'#')) continue;
            if(strpos($l,'=') !== false){
                [$kk,$vv] = explode('=', $l, 2);
                $kk = trim($kk);
                $vv = trim($vv, " \t\n\r\0\x0B\"'");
                if($kk === $k) return $vv;
            }
        }
    }
    $val = getenv($k);
    return $val !== false ? $val : $d;
}
$host = env('DB_HOST','127.0.0.1');
$port = env('DB_PORT','3306');
$db   = env('DB_DATABASE','worship_cloud');
$user = env('DB_USERNAME','root');
$pass = env('DB_PASSWORD','');
try{
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
    $dbh = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    // ensure migrations table exists
    $dbh->exec("CREATE TABLE IF NOT EXISTS migrations (id INT AUTO_INCREMENT PRIMARY KEY, migration VARCHAR(255) NOT NULL, batch INT NOT NULL)");
    // check existing
    $stmt = $dbh->prepare('SELECT COUNT(*) FROM migrations WHERE migration = ?');
    $stmt->execute([$name]);
    $exists = $stmt->fetchColumn();
    if($exists){
        echo "Migration already recorded: {$name}\n";
        exit(0);
    }
    $max = $dbh->query('SELECT COALESCE(MAX(batch),0) FROM migrations')->fetchColumn();
    $next = $max + 1;
    $ins = $dbh->prepare('INSERT INTO migrations (migration, batch) VALUES (?,?)');
    $ins->execute([$name, $next]);
    echo "Inserted migration record: {$name} with batch {$next}\n";
}catch(Exception $e){
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
    exit(1);
}

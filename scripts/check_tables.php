<?php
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
    echo "Connected to DB: {$db}@{$host}:{$port}\n";
    $rows = $dbh->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM);
    if(!$rows){
        echo "No tables found\n";
        exit(0);
    }
    foreach($rows as $r){ echo $r[0] . PHP_EOL; }

    // Check specifically for users table in information_schema
    $stmt = $dbh->prepare("SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_schema = :db AND table_name = 'users'");
    $stmt->execute([':db' => $db]);
    $cnt = $stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0;
    echo "\nusers table present: " . ($cnt ? 'yes' : 'no') . PHP_EOL;

    // Show recent migrations
    echo "\nRecent migrations:" . PHP_EOL;
    try{
        $mrows = $dbh->query('SELECT migration FROM migrations ORDER BY id DESC LIMIT 20')->fetchAll(PDO::FETCH_COLUMN);
        foreach($mrows as $m){ echo " - " . $m . PHP_EOL; }
    }catch(Exception $e){
        echo "Could not read migrations table: " . $e->getMessage() . PHP_EOL;
    }
}catch(Exception $e){
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}

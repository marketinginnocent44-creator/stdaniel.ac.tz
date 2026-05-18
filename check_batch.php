<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=stdaniel;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SHOW COLUMNS FROM registrations LIKE 'batch_id'");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo "batch_id column EXISTS in registrations\n";
    print_r($row);
} else {
    echo "batch_id column NOT FOUND in registrations\n";
}

// Also check what the migrations table shows
$stmt2 = $pdo->query("SELECT * FROM migrations WHERE migration LIKE '%batch_id%'");
$rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
echo "\nMigration records for batch_id:\n";
if (count($rows) > 0) {
    foreach ($rows as $r) {
        print_r($r);
    }
} else {
    echo "  (none found)\n";
}

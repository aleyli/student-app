<?php
// Command-line script to query the students table in database/database.sqlite
// Usage: php scripts/query_sqlite.php [search-term]
// Defaults to searching for 'alely'

$search = $argv[1] ?? 'alely';

$dbPath = __DIR__ . '/../database/database.sqlite';
if (!file_exists($dbPath)) {
    fwrite(STDERR, "Database file not found at $dbPath\n");
    fwrite(STDERR, "Create the file or run migrations (php artisan migrate) to create the students table.\n");
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if students table exists
    $tbl = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name='students';");
    $tbl->execute();
    if (!$tbl->fetch()) {
        echo "Table 'students' does not exist in $dbPath.\n";
        echo "Run migrations (php artisan migrate) or create the table before querying.\n";
        exit(2);
    }

    $sql = "SELECT * FROM students WHERE name LIKE :name COLLATE NOCASE";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => '%' . $search . '%']);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($rows)) {
        echo "No students found matching '{$search}'.\n";
        exit(0);
    }

    // Print results as JSON for easy parsing
    echo json_encode($rows, JSON_PRETTY_PRINT) . PHP_EOL;
    exit(0);

} catch (PDOException $e) {
    fwrite(STDERR, "PDO Error: " . $e->getMessage() . "\n");
    exit(3);
}

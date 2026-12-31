
<?php

// Datubāzes faila atrašanās vieta
$dbFile = getenv('DB_PATH') ?: __DIR__ . '/../database/datoru_remonts.db';

try {

    // Izveido datubāzes mapi, ja tā neeksistē
    $dbDirectory = dirname($dbFile);

    if (!is_dir($dbDirectory)) {
        mkdir($dbDirectory, 0775, true);
    }

    // Savienojums ar SQLite datubāzi
    $db = new PDO('sqlite:' . $dbFile);

    $db->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $db->exec("PRAGMA foreign_keys = ON");

} catch (PDOException $e) {

    // Ieraksta precīzu kļūdu Render žurnālos
    error_log("DATABASE CONNECTION ERROR: " . $e->getMessage());

    die("Neizdevas pieslegties datubazei.");

}
<?php

// Datubazes faila atrašanas vieta
$dbFile = getenv('DB_PATH') ?: __DIR__ . '/../database/datoru_remonts.db';

try {

    // Izveido datubazes mapi, ja ta neeksiste
    $dbDirectory = dirname($dbFile);

    if (!is_dir($dbDirectory)) {
        mkdir($dbDirectory, 0775, true);
    }

    // Savienojums ar SQLite datubazi
    $db = new PDO('sqlite:' . $dbFile);

    $db->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $db->exec("PRAGMA foreign_keys = ON");

} catch (PDOException $e) {

    die("Neizdevas pieslegties datubazei.");

}
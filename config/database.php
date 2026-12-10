<?php

// Datubāzes faila atrašanās vieta
$dbFile = __DIR__ . '/../database/datoru_remonts.db';

try {

    // Savienojums ar SQLite datubāzi
    $db = new PDO('sqlite:' . $dbFile);

    // Ieslēdz kļūdu paziņojumus
    $db->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Ieslēdz ārējo atslēgu pārbaudi
    $db->exec("PRAGMA foreign_keys = ON");

} catch (PDOException $e) {

    die("Neizdevās pieslēgties datubāzei.");

}
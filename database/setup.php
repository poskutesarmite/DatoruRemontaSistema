<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Izmantojam to pašu datubāzes ceļu, ko config/database.php
$dbFile = getenv('DB_PATH') ?: __DIR__ . '/datoru_remonts.db';

// Izveidojam mapi, ja tā neeksistē
$dbDirectory = dirname($dbFile);

if (!is_dir($dbDirectory)) {
    mkdir($dbDirectory, 0775, true);
}

try {

    $db = new PDO('sqlite:' . $dbFile);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("PRAGMA foreign_keys = ON");

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'customer',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS customers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER,
            phone TEXT,
            address TEXT,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS devices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_id INTEGER NOT NULL,
            manufacturer TEXT NOT NULL,
            model TEXT NOT NULL,
            serial_number TEXT,
            device_type TEXT,
            FOREIGN KEY (customer_id) REFERENCES customers(id)
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS repair_requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            device_id INTEGER NOT NULL,
            technician_id INTEGER,
            problem_description TEXT NOT NULL,
            diagnostic_result TEXT,
            status TEXT NOT NULL DEFAULT 'Jauns',
            estimated_cost REAL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (device_id) REFERENCES devices(id),
            FOREIGN KEY (technician_id) REFERENCES users(id)
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS repair_actions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            request_id INTEGER NOT NULL,
            technician_id INTEGER,
            description TEXT NOT NULL,
            work_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (request_id) REFERENCES repair_requests(id),
            FOREIGN KEY (technician_id) REFERENCES users(id)
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS parts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            quantity INTEGER NOT NULL DEFAULT 0,
            price REAL NOT NULL DEFAULT 0
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS request_parts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            request_id INTEGER NOT NULL,
            part_id INTEGER NOT NULL,
            quantity INTEGER NOT NULL DEFAULT 1,
            FOREIGN KEY (request_id) REFERENCES repair_requests(id),
            FOREIGN KEY (part_id) REFERENCES parts(id)
        )
    ");

    echo "Datubāzes tabulas veiksmīgi izveidotas!";

} catch (PDOException $e) {

    error_log("DATABASE SETUP ERROR: " . $e->getMessage());

    die("Neizdevās izveidot datubāzi.");

}
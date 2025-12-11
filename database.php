<?php

// Setting up the DB for XAMPP
$DB_HOST = "localhost";
$DB_NAME = "detailing_data";
$DB_USER = 'root';
$DB_PASS = '';

$options = [
    // Exceptions for DB connection errors
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    // Returns the rows to their respective columns
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Lets MySQL handle the datatype an ensuring that it remains the same no matter what a user inputs to the form 
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Creating a try/catch method for DB connection errors

try {
    // PDO = PHP Data Objects -- used for creating the connection from PHP to MySQL
    $pdo = new PDO("mysql:host=$DB_HOST; dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    exit('Database connection Failed: ' . htmlspecialchars($e->getMessage()));
}
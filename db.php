<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "conference_db";

$servername = 'localhost';
$username = 'np03cs4a240199';
$password = 'wAFF9K5Fpz';
$dbname = 'np03cs4a240199';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
// echo "Connected successfully";

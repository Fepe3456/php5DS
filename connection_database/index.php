<?php

$user = "root"; 
$password = "root"; 
// At home --> $dsn = "mysql:host=localhost;dbname=db";
$port = "3306"; 
$dsn = "mysql:host=db;$port";

$pdo = new PDO($dsn, $user, $password);

// Create database and use it 
$pdo->exec("CREATE DATABASE IF NOT EXISTS db");
$pdo->exec("USE db");

//Create a table 
$pdo->exec("CREATE TABLE IF NOT EXISTS test(
    IdTest INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(30) NOT NULL
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS user(
    idUser INT AUTO_INCREMENT PRIMARY KEY,
    name varchar(30) NOT NULL,
    surname varchar(30) NOT NULL,
    email varchar(50) NOT NULL
)");

// Insert values into the table 
$pdo->exec("INSERT INTO test (Name) VALUES ('Federico')");

?>

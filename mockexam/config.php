<?php
if (PHP_SAPI === 'cli-server') {
    
    $host = '127.0.0.1;port=3307';
} else {
    
    $host = 'localhost';
}

$db = 'np03cs4a250083';       
$user = 'np03cs4a250083';
$pass = 'RwDD5Rp7EKw7TS';      
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
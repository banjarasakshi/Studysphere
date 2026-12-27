<?php

if(PHP_SAPI === 'cli-server'){
	$host = '127.0.0.1;port=3307';
}else{
	$host = 'localhost';
}

$db = 'np02cs4a250176';
$user = 'np02cs4a250176';
$pass = 'ZbGaMZ3znekHHk';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
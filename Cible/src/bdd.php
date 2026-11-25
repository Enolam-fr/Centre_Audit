<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_DATABASE');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

$bdd = new PDO(
    "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
    $user,
    $password
);

$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>
<?php
require_once('config/mysql.php');

/* $mysqlClient = new PDO(
        sprintf('mysql:host=%s;dbname=%s;port=%s;charset=utf8', MYSQL_HOST, MYSQL_NAME, MYSQL_PORT),
        MYSQL_USER,
        MYSQL_PASSWORD
    );
    $mysqlClient->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */

try {
    $mysqlClient = new PDO("mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_NAME . ";charset=utf8", MYSQL_USER, MYSQL_PASSWORD);

    //$mysqlClient = new PDO("mysql:host=MYSQL_HOST;dbname=MYSQL_NAME;charset=utf8", MYSQL_USER, MYSQL_PASSWORD);

$mysqlClient->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo"Connexion Réussie";
   
} catch (Exception $exception) {
    die("Erreur de connexion : " . $exception->getMessage());
}
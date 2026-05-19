<?php
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "news_system2";

$dbConn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if($dbConn->connect_error){
    die("Database connection failed: " . $dbConn->connect_error);
}
?>
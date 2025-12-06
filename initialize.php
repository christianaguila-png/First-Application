<?php
session_start();

$db_hostname = "localhost";
$db_username = "root";
$db_pass = "";
$db_name = "sample_db";

$connection = new mysqli($db_hostname, $db_username, $db_pass, $db_name);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>
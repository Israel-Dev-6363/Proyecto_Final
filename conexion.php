<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'asistencia_escolar';
$port = 3307;

$coon = mysqli_connect($host, $username, $password, $dbname, $port);

if (!$coon) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>
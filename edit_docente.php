<?php 

include("conexion.php");


$id = $_POST['ID'];
$asistencia = $_POST['asistencia'];

$sql = "UPDATE estudiante SET asistencia = '$asistencia' WHERE id = '$id'";
$query = mysqli_query($coon,$sql);

if($query){
    header("location: docente.php");
}

?>
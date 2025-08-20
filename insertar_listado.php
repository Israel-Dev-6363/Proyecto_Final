<?php 

include("conexion.php");


$id = null;
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$email=$_POST['email'];
$grado=$_POST['grado'];
$seccion=$_POST['seccion'];
$asistencia=$_POST['asistencia'];

$sql = "INSERT INTO estudiante VALUES ('$id','$nombre','$apellido','$email','$grado','$seccion','$asistencia')";
$query = mysqli_query($coon,$sql);

if($query){
    header("location: estudiante.php");
}

?>
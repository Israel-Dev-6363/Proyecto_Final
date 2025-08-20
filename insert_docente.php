<?php 

include("conexion.php");


$id = null;
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$email=$_POST['email'];
$telefono=$_POST['telefono'];
$curso=$_POST['curso'];

$sql = "INSERT INTO docente VALUES ('$id','$nombre','$apellido','$email','$telefono','$curso')";
$query = mysqli_query($coon,$sql);

if($query){
    header("location: docente.php");
}

?>
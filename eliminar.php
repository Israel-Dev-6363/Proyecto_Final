<?php  
include("conexion.php");


$id = $_GET['id'];

$sql = "DELETE FROM estudiante WHERE id='$id' ";

$elim = mysqli_query($coon, $sql);

if($elim){
    header("location: estudiante.php");
}


?>
<?php  
include("conexion.php");


$id = $_GET['id'];

$sql = "DELETE FROM docente WHERE id='$id' ";

$elim = mysqli_query($coon, $sql);

if($elim){
    header("location: docente.php");
}

?>
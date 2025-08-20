<?php

$conn = mysqli_connect("localhost", "root", "", "proyecto_asistencia", 3307); 
$usuario = $_POST['usuario']; 
$contrasena = $_POST['contrasena']; 

$sql = "SELECT u.usuario, r.nombre_rol
                FROM usuario u 
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.usuario = '$usuario' AND u.clave = '$contrasena'"; 
$resultado = mysqli_query($conn, $sql); 

if(mysqli_num_rows($resultado)>0) {

    $filas = mysqli_fetch_assoc($resultado); 
    $nombre = $filas['usuario']; 
    $rol = $filas['nombre_rol']; 

    if($rol == "admin"){
header("Location: interfaz.php");
    }elseif($rol == "docente"){
header("location: interfaz_docente.php");

    }else{
        echo "rol no valido";
    }
}else{
    echo "usuario o contrasena inconrrectos"; 
}


?>
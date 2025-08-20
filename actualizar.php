<?php

include("conexion.php");


$id = $_GET['id'];

$sql = "SELECT * FROM estudiante WHERE id = '$id'";
$query = mysqli_query($coon, $sql);
$row = mysqli_fetch_array($query);


?>

<?php  
include("conexion.php");

// Obtén los datos del estudiante usando el ID
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM estudiante WHERE id = $id";
    $query = mysqli_query($coon, $sql);
    $row = mysqli_fetch_array($query);
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Estudiante - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .content {
            flex: 1;
            padding: 30px 0;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-primary {
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #1b5e20;
            transform: scale(1.05);
            color: #fff;
        }

        footer {
            background: rgba(46, 125, 50, 0.9);
            color: #fff;
        }
    </style>
</head>
<body>
<div class="content container">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> ACTUALIZAR ESTUDIANTE</h4>
        </div>
        <div class="card-body">
            <form action="edit.php" method="post" class="row g-3">
                <input type="hidden" name="ID" value="<?= $row['id'] ?>"/>

                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?= $row['nombre'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Apellido</label>
                    <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?= $row['apellido'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email" value="<?= $row['email'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Grado</label>
                    <input type="text" name="grado" class="form-control" placeholder="Grado" value="<?= $row['grado'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sección</label>
                    <input type="text" name="sección" class="form-control" placeholder="Sección" value="<?= $row['seccion'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Asistencia</label>
                    <select name="asistencia" class="form-select" required>
                        <option value="PRESENTE" <?= $row['asistencia']=="PRESENTE"?"selected":"" ?>>PRESENTE</option>
                        <option value="AUSENTE" <?= $row['asistencia']=="AUSENTE"?"selected":"" ?>>AUSENTE</option>
                        <option value="EXCUSA" <?= $row['asistencia']=="EXCUSA"?"selected":"" ?>>EXCUSA</option>
                    </select>
                </div>
                <div class="col-12">
                    <input type="submit" value="ACTUALIZAR" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</div>

<footer class="text-center py-3 mt-auto">
    &copy; TODOS LOS DERECHOS RESERVADOS: COLEGIO EL PINO / <?= date("d-m-Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
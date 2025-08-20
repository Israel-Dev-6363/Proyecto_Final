<?php

include("conexion.php");


$id = $_GET['id'];

$sql = "SELECT * FROM docente WHERE ID = '$id'";
$query = mysqli_query($coon, $sql);
$row = mysqli_fetch_array($query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Docente - Colegio Los Pinos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background: url('IMAGES/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .content {
            flex: 1; /* Ocupa el espacio restante */
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            margin-top: 30px;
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

        .input-group-text {
            background-color: #2e7d32;
            color: #fff;
            border: none;
        }

        .form-control {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
<div class="content">
    <div class="container mt-5">
        <!-- Formulario -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4><i class="bi bi-pencil-square"></i> ACTUALIZAR INFORMACIÓN</h4>
            </div>
            <div class="card-body">
                <form action="edit_docente.php" method="post" class="row g-3">
                    <input type="hidden" name="ID" value="<?=$row['id']?>"/>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?=$row['nombre']?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?=$row['apellido']?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Email" value="<?=$row['email']?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                            <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?=$row['telefono']?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-book-fill"></i></span>
                            <input type="text" name="curso" class="form-control" placeholder="Curso" value="<?=$row['curso']?>">
                        </div>
                    </div>

                    <div class="col-6">
                        <input type="submit" value="ACTUALIZAR" class="btn btn-primary w-100">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-auto">
    &copy; TODOS LOS DERECHOS RESERVADOS: COLEGIO EL PINO / <?= date("d-m-Y") ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGREGAR ESTUDIANTE - Colegio Los Pinos</title>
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
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
        }

        .content {
            flex: 1;
            padding: 30px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        header {
            background: rgba(46, 125, 50, 0.9);
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            animation: fadeIn 0.8s ease;
            width: 100%;
            max-width: 900px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-success {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #3498db 0%, #8e44ad 100%);
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        footer {
            background: rgba(46, 125, 50, 0.9);
            color: #fff;
        }

        .btn-outline-light {
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background-color: #1b5e20;
            color: #fff;
            transform: scale(1.05);
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(38, 117, 252, 0.25);
            border-color: #2575fc;
        }
    </style>
</head>
<body>
<header class="text-white shadow-sm">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px;">
                <i class="bi bi-person-plus-fill text-success" style="font-size: 2.5rem;"></i>
            </div>
            <h2 class="m-0">GESTOR DE ESTUDIANTES</h2>
        </div>
        <nav>
            <a href="interfaz.php" class="btn btn-outline-light me-2">
                <i class="bi bi-house-door"></i> INICIO
            </a>
            <a href="agregar_estudiante.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> AGREGAR
            </a>
        </nav>
    </div>
</header>

<div class="content container">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white" style="background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);">
            <h4 class="mb-0"><i class="bi bi-person-plus-fill"></i> AGREGAR ESTUDIANTE</h4>
        </div>
        <div class="card-body">
            <form action="insertar_listado.php" method="post" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">NOMBRE</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Diego" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">APELLIDO</label>
                    <input type="text" name="apellido" class="form-control" placeholder="Ej. Garcia" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">EMAIL</label>
                    <input type="email" name="email" class="form-control" placeholder="Ej. diego@gmail.com" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">GRADO</label>
                    <input type="text" name="grado" class="form-control" placeholder="Ej. 5to Computación" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">SECCIÓN</label>
                    <input type="text" name="seccion" class="form-control" placeholder="Ej. A" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ASISTENCIA</label>
                    <select name="asistencia" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="PRESENTE">PRESENTE</option>
                        <option value="AUSENTE">AUSENTE</option>
                        <option value="EXCUSA">EXCUSA</option>
                    </select>
                </div>
                <div class="col-12 mt-4">
                    <input type="submit" value="AGREGAR ESTUDIANTE" class="btn btn-success w-100 py-3" style="font-size: 1.2rem;">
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
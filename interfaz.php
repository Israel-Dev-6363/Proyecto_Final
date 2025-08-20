<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
        }
        .admin-header {
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .admin-body {
            padding: 30px;
        }
        .admin-btn {
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s;
            margin-bottom: 15px;
            width: 100%;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-btn i {
            font-size: 24px;
            margin-right: 10px;
        }
        .btn-students {
            background: linear-gradient(135deg, #3498db 0%, #8e44ad 100%);
            color: white;
            border: none;
        }
        .btn-teachers {
            background: linear-gradient(135deg, #e74c3c 0%, #f39c12 100%);
            color: white;
            border: none;
        }
        .btn-exit {
            background: linear-gradient(135deg, #2c3e50 0%, #7f8c8d 100%);
            color: white;
            border: none;
        }
        .admin-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h2><i class="fas fa-user-cog me-2"></i>ADMIN</h2>
        </div>
        
        <div class="admin-body">
            <form action="estudiante.php" method="POST">
                <button type="submit" class="admin-btn btn-students">
                    <i class="fas fa-user-graduate"></i>Estudiantes
                </button>
            </form>
            <form action="docente.php" method="POST">
                <button type="submit" class="admin-btn btn-teachers">
                    <i class="fas fa-chalkboard-teacher"></i>DOCENTE
                </button>
            </form>
            <form action="login.php" method="POST">
                <button type="submit" class="admin-btn btn-exit">
                    <i class="fas fa-sign-out-alt"></i>EXIT
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
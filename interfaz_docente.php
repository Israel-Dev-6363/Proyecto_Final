<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Docente</title>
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
        .teacher-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .teacher-header {
            background: linear-gradient(135deg, #2c3e50 0%, #4ca1af 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .teacher-body {
            padding: 30px;
        }
        .teacher-btn {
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
        .teacher-btn i {
            font-size: 24px;
            margin-right: 10px;
        }
        .btn-students {
            background: linear-gradient(135deg, #3498db 0%, #8e44ad 100%);
            color: white;
            border: none;
        }
        .btn-exit {
            background: linear-gradient(135deg, #2c3e50 0%, #7f8c8d 100%);
            color: white;
            border: none;
        }
        .teacher-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="teacher-container">
        <div class="teacher-header">
            <h2><i class="fas fa-chalkboard-teacher me-2"></i>PANEL DE DOCENTE</h2>
        </div>
        
        <div class="teacher-body">
            <form action="estudiantes_docente.php" method="POST">
                <button type="submit" class="teacher-btn btn-students">
                    <i class="fas fa-user-graduate"></i>Estudiantes
                </button>
            </form>
            <form action="login.php" method="POST">
                <button type="submit" class="teacher-btn btn-exit">
                    <i class="fas fa-sign-out-alt"></i>EXIT
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
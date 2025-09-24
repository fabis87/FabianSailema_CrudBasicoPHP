<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <?php
                        require_once 'config/database.php';
                        require_once 'models/Estudiante.php';

                        $database = new Database();
                        $db = $database->getConnection();

                        $estudiante = new Estudiante($db);

                        $estudiante->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');

                        if($estudiante->delete()) {
                            echo "<div class='alert alert-success'>";
                            echo "<i class='fas fa-check-circle'></i><br>";
                            echo "<h4>¡Eliminado exitosamente!</h4>";
                            echo "El estudiante fue eliminado de la base de datos.";
                            echo "</div>";
                        } else {
                            echo "<div class='alert alert-danger'>";
                            echo "<i class='fas fa-exclamation-triangle'></i><br>";
                            echo "<h4>Error</h4>";
                            echo "No se pudo eliminar el estudiante.";
                            echo "</div>";
                        }
                        ?>
                        
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Volver al listado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
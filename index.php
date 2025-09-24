<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2><i class="fas fa-graduation-cap"></i> Gestión de Estudiantes</h2>
                        <a href="create.php" class="btn btn-success">
                            <i class="fas fa-plus"></i> Nuevo Estudiante
                        </a>
                    </div>
                    <div class="card-body">
                        <?php
                        require_once 'config/database.php';
                        require_once 'models/Estudiante.php';

                        $database = new Database();
                        $db = $database->getConnection();

                        $estudiante = new Estudiante($db);
                        $stmt = $estudiante->read();
                        $num = $stmt->rowCount();

                        if($num > 0) {
                            echo "<div class='table-responsive'>";
                            echo "<table class='table table-striped table-hover'>";
                            echo "<thead class='table-dark'>";
                            echo "<tr>";
                            echo "<th>ID</th>";
                            echo "<th>Nombre</th>";
                            echo "<th>Apellido</th>";
                            echo "<th>Cédula</th>";
                            echo "<th>Correo</th>";
                            echo "<th>Teléfono</th>";
                            echo "<th>Acciones</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";

                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                echo "<tr>";
                                echo "<td>{$id}</td>";
                                echo "<td>{$nombre}</td>";
                                echo "<td>{$apellido}</td>";
                                echo "<td>{$cedula}</td>";
                                echo "<td>{$correo}</td>";
                                echo "<td>{$telefono}</td>";
                                echo "<td>";
                                echo "<a href='update.php?id={$id}' class='btn btn-warning btn-sm me-1'>";
                                echo "<i class='fas fa-edit'></i> Editar";
                                echo "</a>";
                                echo "<a href='delete.php?id={$id}' class='btn btn-danger btn-sm' ";
                                echo "onclick='return confirm(\"¿Estás seguro de eliminar este estudiante?\")'>";
                                echo "<i class='fas fa-trash'></i> Eliminar";
                                echo "</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody>";
                            echo "</table>";
                            echo "</div>";
                        } else {
                            echo "<div class='alert alert-info'>";
                            echo "<h4>No hay estudiantes registrados</h4>";
                            echo "<p>Haz clic en 'Nuevo Estudiante' para agregar el primer estudiante.</p>";
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

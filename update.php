<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-user-edit"></i> Editar Estudiante</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        require_once 'config/database.php';
                        require_once 'models/Estudiante.php';

                        $database = new Database();
                        $db = $database->getConnection();

                        $estudiante = new Estudiante($db);

                        $estudiante->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');
                        $estudiante->readOne();

                        if($_POST) {
                            $estudiante->nombre = $_POST['nombre'];
                            $estudiante->apellido = $_POST['apellido'];
                            $estudiante->cedula = $_POST['cedula'];
                            $estudiante->correo = $_POST['correo'];
                            $estudiante->telefono = $_POST['telefono'];

                            if($estudiante->update()) {
                                echo "<div class='alert alert-success'>";
                                echo "El estudiante fue actualizado exitosamente.";
                                echo "</div>";
                                echo "<a href='index.php' class='btn btn-primary'>Volver al listado</a>";
                            } else {
                                echo "<div class='alert alert-danger'>";
                                echo "No se pudo actualizar el estudiante. Verifique que la cédula no esté duplicada.";
                                echo "</div>";
                            }
                        }
                        ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id=" . $_GET['id']); ?>" method="post">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       value="<?php echo htmlspecialchars($estudiante->nombre, ENT_QUOTES); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="apellido" class="form-label">Apellido *</label>
                                <input type="text" class="form-control" id="apellido" name="apellido" 
                                       value="<?php echo htmlspecialchars($estudiante->apellido, ENT_QUOTES); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cedula" class="form-label">Cédula *</label>
                                <input type="text" class="form-control" id="cedula" name="cedula" 
                                       value="<?php echo htmlspecialchars($estudiante->cedula, ENT_QUOTES); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" 
                                       value="<?php echo htmlspecialchars($estudiante->correo, ENT_QUOTES); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" 
                                       value="<?php echo htmlspecialchars($estudiante->telefono, ENT_QUOTES); ?>">
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary me-md-2">Cancelar</a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Actualizar Estudiante
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

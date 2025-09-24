# CRUD Estudiantes - PHP con XAMPP

Este es un sistema CRUD básico para gestionar estudiantes desarrollado en PHP usando XAMPP.

## Características

- ✅ Crear nuevos estudiantes
- ✅ Leer y listar estudiantes
- ✅ Actualizar información de estudiantes
- ✅ Eliminar estudiantes
- ✅ Interfaz moderna con Bootstrap 5
- ✅ Validación de datos
- ✅ Diseño responsive

## Estructura del Proyecto

```
├── config/
│   └── database.php          # Configuración de conexión a BD
├── models/
│   └── Estudiante.php        # Modelo de datos para estudiantes
├── index.php                 # Página principal (listado)
├── create.php               # Formulario para crear estudiantes
├── update.php               # Formulario para editar estudiantes
├── delete.php               # Proceso de eliminación
└── database.sql             # Script SQL para crear la BD
```

## Instalación

1. **Configurar XAMPP:**
   - Asegúrate de que Apache y MySQL estén ejecutándose en XAMPP

2. **Crear la base de datos:**
   - Abre phpMyAdmin (http://localhost/phpmyadmin)
   - Ejecuta el script `database.sql` para crear la base de datos y tabla

3. **Configurar conexión:**
   - El archivo `config/database.php` está configurado para XAMPP por defecto:
     - Host: localhost
     - Usuario: root
     - Contraseña: (vacía)
     - Base de datos: crud_estudiantes

4. **Acceder al sistema:**
   - Navega a: http://localhost/FabianSailema_CrudBasicoPHP/

## Uso

- **Ver estudiantes:** La página principal muestra todos los estudiantes registrados
- **Agregar estudiante:** Haz clic en "Nuevo Estudiante" y completa el formulario
- **Editar estudiante:** Haz clic en "Editar" junto al estudiante que quieres modificar
- **Eliminar estudiante:** Haz clic en "Eliminar" y confirma la acción

## Campos del Estudiante

- **Nombre** (requerido)
- **Apellido** (requerido)
- **Cédula** (requerido, único)
- **Correo Electrónico** (opcional)
- **Teléfono** (opcional)

## Tecnologías Utilizadas

- PHP 7.4+
- MySQL
- Bootstrap 5
- Font Awesome
- PDO para conexión a base de datos

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Estudiantes</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
        }
        th {
            background-color: #eee;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: inline-block;
            width: 140px;
        }
        input[type="text"], input[type="date"], input[type="tel"] {
            width: 200px;
            padding: 5px;
        }
        .btn-delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Agregar Estudiante</h1>
<form action="/MVC_Ejercicio2/public/add_p" method="post">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required /><br /><br />

    <label for="telefono">Teléfono:</label>
    <input type="tel" id="telefono" name="teléfono" pattern="[0-9]{7,15}" required /><br /><br />

    <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
    <input type="date" id="fecha_nacimiento" name="fecha de nacimiento" required /><br /><br />

    <label for="direccion">Dirección:</label>
    <input type="text" id="direccion" name="dirección" required /><br /><br />

    <input type="submit" value="Agregar" />
</form>

<h2>Lista de Estudiantes</h2>
<?php if (!empty($personas)): ?>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Fecha de Nacimiento</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($personas as $persona): ?>
        <tr>
            <td><?php echo htmlspecialchars($persona->nombre); ?></td>
            <td><?php echo htmlspecialchars($persona->teléfono); ?></td>
            <td><?php echo htmlspecialchars($persona->fecha_de_nacimiento); ?></td>
            <td><?php echo htmlspecialchars($persona->dirección); ?></td>
            <td>
                <a class="btn-delete" href="/MVC_Ejercicio2/public/remove/<?php echo urlencode($persona->nombre); ?>" onclick="return confirm('¿Seguro que quieres eliminar este registro?');">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No hay estudiantes registrados.</p>
<?php endif; ?>

</body>
</html>


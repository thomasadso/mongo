<?php
require 'vendor/autoload.php';

$cliente = new MongoDB\Client("mongodb+srv://tccpcsf_db_user:vfdWGpaSIpvvN5kb@clusterpractica1mongo.o08m1ks.mongodb.net/?appName=CLUSTERPRACTICA1MONGO");
$db = $cliente->sena;
$coleccion = $db->aprendices;

$documentos = $coleccion->find();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Listado de Registros</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html">Práctica 2</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.html">Registro</a></li>
                    <li class="nav-item"><a class="nav-link active" href="listar.php">Ver Registros</a></li>
                    <li class="nav-item"><a class="nav-link" href="soporte.html">Soporte AgroConecta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="text-center mb-4">Listado de Aprendices Registrados</h2>
        <table class="table table-striped table-hover border">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Color</th>
                    <th>Comida</th>
                    <th>Película/Literatura</th>
                    <th>Fecha Registro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documentos as $doc): ?>
                <tr>
                    <td><?php echo $doc['_id']; ?></td>
                    <td><?php echo isset($doc['nombres']) ? $doc['nombres'] : 'N/A'; ?></td>
                    <td><?php echo isset($doc['apellidos']) ? $doc['apellidos'] : 'N/A'; ?></td>
                    <td><?php echo isset($doc['color']) ? $doc['color'] : 'N/A'; ?></td>
                    <td><?php echo isset($doc['comida']) ? $doc['comida'] : 'N/A'; ?></td>
                    <td><?php echo isset($doc['pelicula']) ? $doc['pelicula'] : 'N/A'; ?></td>
                    <td><?php echo isset($doc['registro']) ? $doc['registro'] : 'N/A'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
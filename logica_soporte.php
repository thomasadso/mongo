<?php
date_default_timezone_set('America/Bogota');
$hoy = date("Y-m-d H:i:s");  

require 'vendor/autoload.php';

// ATENCIÓN: Misma cadena de conexión a tu cluster dedicado en Mongo Atlas
$cliente = new MongoDB\Client("mongodb+srv://tccpcsf_db_user:fl99Felfs5JFxwl8@clusterpractica1mongo.o08m1ks.mongodb.net/?appName=CLUSTERPRACTICA1MONGO");
$db = $cliente->sena;
// Usamos una colección distinta para no mezclar los de la práctica original
$coleccion = $db->tickets_soporte; 

$resultado = $coleccion->insertOne([
    "contacto" => $_POST["contacto"],
    "tipo_fallo" => $_POST["tipo_fallo"],
    "descripcion" => $_POST["descripcion"],
    "estado" => "Abierto",
    "fecha_reporte" => $hoy
]);

$id_ticket = $resultado->getInsertedId();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ticket Creado</title>
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success text-center shadow" role="alert">
            <h4 class="alert-heading">¡Reporte Enviado con Éxito!</h4>
            <p>Tu ticket de soporte ha sido registrado correctamente en AgroConecta.</p>
            <hr>
            <p class="mb-0"><strong>ID del Ticket (Mongo):</strong> <?php echo $id_ticket; ?></p>
            <br>
            <a href="soporte.html" class="btn btn-outline-success">Volver al Soporte</a>
            <a href="index.html" class="btn btn-primary">Ir al Inicio</a>
        </div>
    </div>
</body>
</html>
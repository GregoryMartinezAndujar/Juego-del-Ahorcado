<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUEGO DEL AHORCADO</title>
    <link rel="stylesheet" href="./Estilos/estilos.css"> <!-- pillando los estilos -->
</head>

<body>
    <?php
    require_once './Funciones/funciones.php'; //incluye el codigó de otro archivo en esté, si el archivo no existe da un error fatal

    if (empty($_POST)) {
        genrarFormularioDeInicio();
    } else if (isset($_POST['play'])) {
        genrarFormularioDeJuego();
    } else {
        mesanjeDeSalida();
    }
    ?>

</body>

</html>
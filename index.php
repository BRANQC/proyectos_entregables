<?php
// Página de índice simple para navegar a las vistas
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de vistas</title>
    <style>
        body {
            font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;
            background: #f6f8fa;
            color: #111;
            margin: 30px
        }

        .wrap {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.06)
        }

        h1 {
            margin-top: 0
        }

        ul {
            list-style: none;
            padding: 0
        }

        li {
            margin: 8px 0
        }

        a.button {
            display: inline-block;
            padding: 8px 12px;
            background: #0d6efd;
            color: #fff;
            border-radius: 6px;
            text-decoration: none
        }
    </style>
</head>

<body>
    <div class="wrap">
        <h1>Panel de vistas</h1>
        <ul>
            <li><a class="button" href="Vista/VistaUsuarios.php">Usuarios</a></li>
            <li><a class="button" href="Vista/VistaEstado.php">Estados</a></li>
            <li><a class="button" href="Vista/VistaEntregable.php">Entregables</a></li>
            <li><a class="button" href="Vista/VistaVariableEstrategica.php">Variables Estratégicas</a></li>
            <li><a class="button" href="Vista/VistaTipoProducto.php">Tipo Producto</a></li>
            <li><a class="button" href="Vista/VistaTipoProyecto.php">Tipo Proyecto</a></li>
            <li><a class="button" href="Vista/VistaTipoResponsable.php">Tipo Responsable</a></li>
        </ul>
    </div>
</body>

</html>
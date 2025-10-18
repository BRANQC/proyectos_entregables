<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar entregables
$objControlEnt = new ControlEntidad('entregable');
$arregloEntregables = $objControlEnt->listar();

// Valores por defecto para el formulario
$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$codigo = $_POST['txtCodigo'] ?? '';
$titulo = $_POST['txtTitulo'] ?? '';
$descripcion = $_POST['txtDescripcion'] ?? '';
$fecha_inicio = $_POST['txtFechaInicio'] ?? '';
$fecha_fin_prevista = $_POST['txtFechaFinPrevista'] ?? '';
$fecha_modificacion = $_POST['txtFechaModificacion'] ?? '';
$fecha_finalizacion = $_POST['txtFechaFinalizacion'] ?? '';

switch ($boton) {
    case 'Guardar':
        $datos = [
            'codigo' => $codigo,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin_prevista' => $fecha_fin_prevista,
            'fecha_modificacion' => $fecha_modificacion,
            'fecha_finalizacion' => $fecha_finalizacion
        ];
        $obj = new Entidad($datos);
        $ctrl = new ControlEntidad('entregable');
        $ctrl->guardar($obj);
        header("Location: VistaEntregable.php");
        exit;

    case 'Consultar':
        $ctrl = new ControlEntidad('entregable');
        $e = $ctrl->buscarPorId('id', $id);
        if ($e !== null) {
            $id = $e->__get('id');
            $codigo = $e->__get('codigo');
            $titulo = $e->__get('titulo');
            $descripcion = $e->__get('descripcion');
            $fecha_inicio = $e->__get('fecha_inicio');
            $fecha_fin_prevista = $e->__get('fecha_fin_prevista');
            $fecha_modificacion = $e->__get('fecha_modificacion');
            $fecha_finalizacion = $e->__get('fecha_finalizacion');
        } else {
            $mensaje = "Entregable no encontrado.";
        }
        break;

    case 'Modificar':
        $datos = [
            'id' => $id,
            'codigo' => $codigo,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin_prevista' => $fecha_fin_prevista,
            'fecha_modificacion' => $fecha_modificacion,
            'fecha_finalizacion' => $fecha_finalizacion
        ];
        $obj = new Entidad($datos);
        $ctrl = new ControlEntidad('entregable');
        $ctrl->modificar('id', $id, $obj);
        header("Location: VistaEntregable.php");
        exit;

    case 'Borrar':
        $ctrl = new ControlEntidad('entregable');
        $ctrl->borrar('id', $id);
        header("Location: VistaEntregable.php");
        exit;

    default:
        // no action
        break;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entregables - CRUD</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
    <div class="card">
        <div class="view-header">
            <h1>Entregables</h1>
            <a href="../index.php" class="btn btn-primary">Volver al índice</a>
        </div>

        <?php if(!empty($mensaje)): ?>
            <p style="color:red"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form action="VistaEntregable.php" method="post">
            <div class="form-row">
                <label for="txtId">ID</label>
                <input type="text" id="txtId" name="txtId" value="<?php echo htmlspecialchars($id); ?>" placeholder="ID (para consultar/modificar/borrar)">
            </div>

            <div class="form-row">
                <label for="txtCodigo">Código</label>
                <input type="text" id="txtCodigo" name="txtCodigo" value="<?php echo htmlspecialchars($codigo); ?>" placeholder="Código">
            </div>

            <div class="form-row">
                <label for="txtTitulo">Título</label>
                <input type="text" id="txtTitulo" name="txtTitulo" value="<?php echo htmlspecialchars($titulo); ?>" placeholder="Título">
            </div>

            <div class="form-row">
                <label for="txtDescripcion">Descripción</label>
                <textarea id="txtDescripcion" name="txtDescripcion"><?php echo htmlspecialchars($descripcion); ?></textarea>
            </div>

            <div class="form-row">
                <label for="txtFechaInicio">Fecha inicio</label>
                <input type="date" id="txtFechaInicio" name="txtFechaInicio" value="<?php echo htmlspecialchars($fecha_inicio); ?>">
            </div>

            <div class="form-row">
                <label for="txtFechaFinPrevista">Fecha fin prevista</label>
                <input type="date" id="txtFechaFinPrevista" name="txtFechaFinPrevista" value="<?php echo htmlspecialchars($fecha_fin_prevista); ?>">
            </div>

            <div class="form-row">
                <label for="txtFechaModificacion">Fecha modificación</label>
                <input type="date" id="txtFechaModificacion" name="txtFechaModificacion" value="<?php echo htmlspecialchars($fecha_modificacion); ?>">
            </div>

            <div class="form-row">
                <label for="txtFechaFinalizacion">Fecha finalización</label>
                <input type="date" id="txtFechaFinalizacion" name="txtFechaFinalizacion" value="<?php echo htmlspecialchars($fecha_finalizacion); ?>">
            </div>

            <div class="buttons">
                <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
                <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
                <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
                <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrarEnt">Borrar</button>
            </div>
        </form>

    </div>

    <div class="card">
        <h2>Lista de entregables</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Fecha inicio</th>
                    <th>Fecha fin prevista</th>
                    <th>Fecha mod.</th>
                    <th>Fecha fin</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($arregloEntregables as $e): ?>
                <tr>
                    <td><?php echo htmlspecialchars($e->__get('id')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('codigo')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('titulo')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('fecha_inicio')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('fecha_fin_prevista')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('fecha_modificacion')); ?></td>
                    <td><?php echo htmlspecialchars($e->__get('fecha_finalizacion')); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const btnBorrar = document.getElementById('btnBorrarEnt');
            if(btnBorrar){
                btnBorrar.addEventListener('click', function(ev){
                    const idField = document.getElementById('txtId');
                    if(!idField || idField.value.trim() === ''){ ev.preventDefault(); alert('Ingrese un ID para borrar.'); return; }
                    const ok = confirm('¿Confirma que desea borrar el entregable con ID ' + idField.value + '?');
                    if(!ok) ev.preventDefault();
                });
            }
        });
    </script>
</body>
</html>

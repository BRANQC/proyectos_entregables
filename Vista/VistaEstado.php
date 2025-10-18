<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar estados
$objControlEstado = new ControlEntidad('estado');
$arregloEstados = $objControlEstado->listar();

// Valores por defecto para el formulario
$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$nombre = $_POST['txtNombre'] ?? '';
$descripcion = $_POST['txtDescripcion'] ?? '';

switch ($boton) {
    case 'Guardar':
        $datosEstado = [
            'nombre' => $nombre,
            'descripcion' => $descripcion
        ];
        $objEstado = new Entidad($datosEstado);
        $objControlEstado = new ControlEntidad('estado');
        $objControlEstado->guardar($objEstado);
        header("Location: VistaEstado.php");
        exit;

    case 'Consultar':
        $objControlEstado = new ControlEntidad('estado');
        $estadoConsultado = $objControlEstado->buscarPorId('id', $id);

        if ($estadoConsultado !== null) {
            $id = $estadoConsultado->__get('id');
            $nombre = $estadoConsultado->__get('nombre');
            $descripcion = $estadoConsultado->__get('descripcion');
        } else {
            $mensaje = "Estado no encontrado.";
        }
        break;

    case 'Modificar':
        $datosEstado = [
            'id' => $id,
            'nombre' => $nombre,
            'descripcion' => $descripcion
        ];
        $objEstado = new Entidad($datosEstado);
        $objControlEstado = new ControlEntidad('estado');
        $objControlEstado->modificar('id', $id, $objEstado);
        header("Location: VistaEstado.php");
        exit;

    case 'Borrar':
        $objControlEstado = new ControlEntidad('estado');
        $objControlEstado->borrar('id', $id);
        header("Location: VistaEstado.php");
        exit;

    default:
        // No action
        break;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Estados - CRUD</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
    <div class="card">
    <div class="view-header">
        <h1>Estados</h1>
        <a href="../index.php" class="btn btn-primary">Volver al índice</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form action="VistaEstado.php" method="post">
        <div class="form-row">
            <label for="txtId">ID</label>
            <input type="text" id="txtId" name="txtId" placeholder="ID (para consultar/modificar/borrar)" value="<?php echo htmlspecialchars($id); ?>">
        </div>

        <div class="form-row">
            <label for="txtNombre">Nombre</label>
            <input type="text" id="txtNombre" name="txtNombre" placeholder="Nombre" value="<?php echo htmlspecialchars($nombre); ?>">
        </div>

        <div class="form-row">
            <label for="txtDescripcion">Descripción</label>
            <textarea id="txtDescripcion" name="txtDescripcion" rows="4"><?php echo htmlspecialchars($descripcion); ?></textarea>
        </div>

        <div class="buttons">
            <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
            <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
            <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
            <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrarEstado">Borrar</button>
        </div>

        <p class="note">Rellena los campos según la acción: para Consultar/Modificar/Borrar indica el ID; para Guardar completa los demás campos.</p>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const form = document.querySelector('form[action="VistaEstado.php"]');
            const btnBorrar = document.getElementById('btnBorrarEstado');
            const btnGuardar = form.querySelector('button[name="boton"][value="Guardar"]');
            const btnConsultar = form.querySelector('button[name="boton"][value="Consultar"]');
            const btnModificar = form.querySelector('button[name="boton"][value="Modificar"]');

            const idField = document.getElementById('txtId');
            const nombreField = document.getElementById('txtNombre');
            const descField = document.getElementById('txtDescripcion');

            function clearRequired(){
                [idField, nombreField, descField].forEach(f => { if(f) f.removeAttribute('required'); });
            }

            if(btnGuardar){
                btnGuardar.addEventListener('click', function(){
                    clearRequired();
                    if(nombreField) nombreField.setAttribute('required','required');
                });
            }

            if(btnModificar){
                btnModificar.addEventListener('click', function(){
                    clearRequired();
                    if(idField) idField.setAttribute('required','required');
                    if(nombreField) nombreField.setAttribute('required','required');
                });
            }

            if(btnConsultar){
                btnConsultar.addEventListener('click', function(){
                    clearRequired();
                    if(idField) idField.setAttribute('required','required');
                });
            }

            if(btnBorrar){
                btnBorrar.addEventListener('click', function(ev){
                    clearRequired();
                    if(!idField || idField.value.trim() === ''){
                        ev.preventDefault();
                        alert('Ingrese un ID para borrar.');
                        return;
                    }
                    const ok = confirm('¿Confirma que desea borrar el estado con ID ' + idField.value + '?');
                    if(!ok) ev.preventDefault();
                });
            }
        });
    </script>

    <h2>Lista de estados</h2>
    <div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($arregloEstados as $estado): ?>
            <tr>
                <td><?php echo htmlspecialchars($estado->__get('id')); ?></td>
                <td><?php echo htmlspecialchars($estado->__get('nombre')); ?></td>
                <td><?php echo htmlspecialchars($estado->__get('descripcion')); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>

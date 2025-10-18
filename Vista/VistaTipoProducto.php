<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar tipos de producto
$ctrl = new ControlEntidad('tipo_producto');
$arr = $ctrl->listar();

$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$nombre = $_POST['txtNombre'] ?? '';
$descripcion = $_POST['txtDescripcion'] ?? '';

switch ($boton) {
    case 'Guardar':
        $datos = ['nombre' => $nombre, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('tipo_producto');
        $c->guardar($obj);
        header('Location: VistaTipoProducto.php');
        exit;

    case 'Consultar':
        $c = new ControlEntidad('tipo_producto');
        $v = $c->buscarPorId('id', $id);
        if ($v !== null) {
            $id = $v->__get('id');
            $nombre = $v->__get('nombre');
            $descripcion = $v->__get('descripcion');
        } else {
            $mensaje = 'Tipo de producto no encontrado.';
        }
        break;

    case 'Modificar':
        $datos = ['id' => $id, 'nombre' => $nombre, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('tipo_producto');
        $c->modificar('id', $id, $obj);
        header('Location: VistaTipoProducto.php');
        exit;

    case 'Borrar':
        $c = new ControlEntidad('tipo_producto');
        $c->borrar('id', $id);
        header('Location: VistaTipoProducto.php');
        exit;
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tipos de Producto - CRUD</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="view-header">
                <h1>Tipos de Producto</h1>
                <a href="../index.php" class="btn btn-primary">Volver al índice</a>
            </div>
            <?php if (!empty($mensaje)): ?><p style="color:red"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

            <form action="VistaTipoProducto.php" method="post">
                <div class="form-row">
                    <label for="txtId">ID</label>
                    <input id="txtId" name="txtId" type="text" value="<?php echo htmlspecialchars($id); ?>" placeholder="ID (para consultar/modificar/borrar)">
                </div>

                <div class="form-row">
                    <label for="txtNombre">Nombre</label>
                    <input id="txtNombre" name="txtNombre" type="text" value="<?php echo htmlspecialchars($nombre); ?>" placeholder="Nombre">
                </div>

                <div class="form-row">
                    <label for="txtDescripcion">Descripción</label>
                    <textarea id="txtDescripcion" name="txtDescripcion"><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <div class="buttons">
                    <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
                    <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
                    <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
                    <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrarTipo">Borrar</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Lista de tipos de producto</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($arr as $v): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($v->__get('id')); ?></td>
                            <td><?php echo htmlspecialchars($v->__get('nombre')); ?></td>
                            <td><?php echo htmlspecialchars($v->__get('descripcion')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form[action="VistaTipoProducto.php"]');
            const btnBorrar = document.getElementById('btnBorrarTipo');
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
                    if(!idField || idField.value.trim() === ''){ ev.preventDefault(); alert('Ingrese un ID para borrar.'); return; }
                    const ok = confirm('¿Confirma que desea borrar el tipo de producto con ID ' + idField.value + '?');
                    if(!ok) ev.preventDefault();
                });
            }
        });
    </script>
</body>
</html>

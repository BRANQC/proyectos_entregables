<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar tipos de responsable
$ctrl = new ControlEntidad('tipo_responsable');
$arr = $ctrl->listar();

$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$titulo = $_POST['txtTitulo'] ?? '';
$descripcion = $_POST['txtDescripcion'] ?? '';

switch ($boton) {
    case 'Guardar':
        $datos = ['titulo' => $titulo, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('tipo_responsable');
        $c->guardar($obj);
        header('Location: VistaTipoResponsable.php');
        exit;

    case 'Consultar':
        $c = new ControlEntidad('tipo_responsable');
        $v = $c->buscarPorId('id', $id);
        if ($v !== null) {
            $id = $v->__get('id');
            $titulo = $v->__get('titulo');
            $descripcion = $v->__get('descripcion');
        } else {
            $mensaje = 'Tipo responsable no encontrado.';
        }
        break;

    case 'Modificar':
        $datos = ['id' => $id, 'titulo' => $titulo, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('tipo_responsable');
        $c->modificar('id', $id, $obj);
        header('Location: VistaTipoResponsable.php');
        exit;

    case 'Borrar':
        $c = new ControlEntidad('tipo_responsable');
        $c->borrar('id', $id);
        header('Location: VistaTipoResponsable.php');
        exit;
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tipos de Responsable - CRUD</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="view-header">
                <h1>Tipos de Responsable</h1>
                <a href="../index.php" class="btn btn-primary">Volver al índice</a>
            </div>
            <?php if (!empty($mensaje)): ?><p style="color:red"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

            <form action="VistaTipoResponsable.php" method="post">
                <div class="form-row">
                    <label for="txtId">ID</label>
                    <input id="txtId" name="txtId" type="text" value="<?php echo htmlspecialchars($id); ?>" placeholder="ID (para consultar/modificar/borrar)">
                </div>

                <div class="form-row">
                    <label for="txtTitulo">Título</label>
                    <input id="txtTitulo" name="txtTitulo" type="text" value="<?php echo htmlspecialchars($titulo); ?>" placeholder="Título">
                </div>

                <div class="form-row">
                    <label for="txtDescripcion">Descripción</label>
                    <textarea id="txtDescripcion" name="txtDescripcion"><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <div class="buttons">
                    <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
                    <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
                    <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
                    <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrarTipoResp">Borrar</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Lista de tipos de responsable</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($arr as $v): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($v->__get('id')); ?></td>
                            <td><?php echo htmlspecialchars($v->__get('titulo')); ?></td>
                            <td><?php echo htmlspecialchars($v->__get('descripcion')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form[action="VistaTipoResponsable.php"]');
            const btnBorrar = document.getElementById('btnBorrarTipoResp');
            const btnGuardar = form.querySelector('button[name="boton"][value="Guardar"]');
            const btnConsultar = form.querySelector('button[name="boton"][value="Consultar"]');
            const btnModificar = form.querySelector('button[name="boton"][value="Modificar"]');

            const idField = document.getElementById('txtId');
            const tituloField = document.getElementById('txtTitulo');
            const descField = document.getElementById('txtDescripcion');

            function clearRequired(){
                [idField, tituloField, descField].forEach(f => { if(f) f.removeAttribute('required'); });
            }

            if(btnGuardar){
                btnGuardar.addEventListener('click', function(){
                    clearRequired();
                    if(tituloField) tituloField.setAttribute('required','required');
                });
            }

            if(btnModificar){
                btnModificar.addEventListener('click', function(){
                    clearRequired();
                    if(idField) idField.setAttribute('required','required');
                    if(tituloField) tituloField.setAttribute('required','required');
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
                    const ok = confirm('¿Confirma que desea borrar el tipo de responsable con ID ' + idField.value + '?');
                    if(!ok) ev.preventDefault();
                });
            }
        });
    </script>
</body>
</html>

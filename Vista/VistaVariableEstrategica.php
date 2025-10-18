<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar variables estrategicas
$ctrl = new ControlEntidad('variable_estrategica');
$arr = $ctrl->listar();

$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$titulo = $_POST['txtTitulo'] ?? '';
$descripcion = $_POST['txtDescripcion'] ?? '';

switch ($boton) {
    case 'Guardar':
        $datos = ['titulo' => $titulo, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('variable_estrategica');
        $c->guardar($obj);
        header('Location: VistaVariableEstrategica.php');
        exit;

    case 'Consultar':
        $c = new ControlEntidad('variable_estrategica');
        $v = $c->buscarPorId('id', $id);
        if ($v !== null) {
            $id = $v->__get('id');
            $titulo = $v->__get('titulo');
            $descripcion = $v->__get('descripcion');
        } else {
            $mensaje = 'Variable no encontrada.';
        }
        break;

    case 'Modificar':
        $datos = ['id' => $id, 'titulo' => $titulo, 'descripcion' => $descripcion];
        $obj = new Entidad($datos);
        $c = new ControlEntidad('variable_estrategica');
        $c->modificar('id', $id, $obj);
        header('Location: VistaVariableEstrategica.php');
        exit;

    case 'Borrar':
        $c = new ControlEntidad('variable_estrategica');
        $c->borrar('id', $id);
        header('Location: VistaVariableEstrategica.php');
        exit;
}
?>

<!doctype html>
<html lang="es">

    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="view-header">
                <h1>Variables estratégicas</h1>
                <a href="../index.php" class="btn btn-primary">Volver al índice</a>
            </div>
            <?php if (!empty($mensaje)): ?><p style="color:red"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

            <form action="VistaVariableEstrategica.php" method="post">
                <div class="form-row"><label for="txtId">ID</label><input id="txtId" name="txtId" type="text" value="<?php echo htmlspecialchars($id); ?>" placeholder="ID"></div>
                <div class="form-row"><label for="txtTitulo">Título</label><input id="txtTitulo" name="txtTitulo" type="text" value="<?php echo htmlspecialchars($titulo); ?>" placeholder="Título"></div>
                <div class="form-row"><label for="txtDescripcion">Descripción</label><textarea id="txtDescripcion" name="txtDescripcion"><?php echo htmlspecialchars($descripcion); ?></textarea></div>

                <div class="buttons">
                    <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
                    <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
                    <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
                    <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrarVar">Borrar</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Lista de variables</h2>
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
            const btn = document.getElementById('btnBorrarVar');
            if (btn) {
                btn.addEventListener('click', function(ev) {
                    const id = document.getElementById('txtId');
                    if (!id || id.value.trim() === '') {
                        ev.preventDefault();
                        alert('Ingrese un ID para borrar.');
                        return;
                    }
                    if (!confirm('¿Confirma que desea borrar la variable con ID ' + id.value + '?')) ev.preventDefault();
                });
            }
        });
    </script>
</body>
</html>
<?php
include_once '../Controlador/ConfigBd.php';
include_once '../Controlador/ControlEntidad.php';
include_once '../Controlador/ControlConexionPdo.php';
include_once '../Modelo/Entidad.php';

// Instancia para listar usuarios (se usará siempre para mostrar la tabla)
$objControlUsuario = new ControlEntidad('usuario');
$arregloUsuarios = $objControlUsuario->listar();

// Valores por defecto para el formulario
$boton = $_POST['boton'] ?? '';
$id = $_POST['txtId'] ?? '';
$email = $_POST['txtEmail'] ?? '';
$contrasena = $_POST['txtContrasena'] ?? '';
$ruta_avatar = $_POST['txtRutaAvatar'] ?? '';
$activo = $_POST['txtActivo'] ?? '';


switch ($boton) {
    case 'Guardar':
        $datosUsuario = [
            'email' => $email,
            'contrasena' => $contrasena,
            'ruta_avatar' => $ruta_avatar,
            'activo' => $activo
        ];
        $objUsuario = new Entidad($datosUsuario);
        $objControlUsuario = new ControlEntidad('usuario');
        $objControlUsuario->guardar($objUsuario);
        // Después de guardar recargamos la lista y limpiamos el formulario
        header("Location: VistaUsuarios.php");
        exit;

    case 'Consultar':
        $objControlUsuario = new ControlEntidad('usuario');
        $usuarioConsultado = $objControlUsuario->buscarPorId('id', $id);

        if ($usuarioConsultado !== null) {
            $id = $usuarioConsultado->__get('id');
            $email = $usuarioConsultado->__get('email');
            $contrasena = $usuarioConsultado->__get('contrasena');
            $ruta_avatar = $usuarioConsultado->__get('ruta_avatar');
            $activo = $usuarioConsultado->__get('activo');
        } else {
            $mensaje = "Usuario no encontrado.";
        }
        break;
    
    case 'Modificar':
        $datosUsuario= [
            'id' => $id,
            'email' => $email,
            'contrasena' => $contrasena,
            'ruta_avatar' => $ruta_avatar,
            'activo' => $activo
        ];
        $objUsuario = new Entidad($datosUsuario);
        $objControlUsuario = new ControlEntidad('usuario');
        $objControlUsuario->modificar('id', $id, $objUsuario);
        header("Location: VistaUsuarios.php");
        exit;
        
    case 'Borrar':
        $objControlUsuario = new ControlEntidad('usuario');
        $objControlUsuario->borrar('id', $id);
        header("Location: VistaUsuarios.php");
        exit;

    default:
        // Acción por defecto o manejo de errores
        break;
        
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios - CRUD</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
    <div class="card">
    <div class="view-header">
        <h1>Usuarios</h1>
        <a href="../index.php" class="btn btn-primary">Volver al índice</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form action="VistaUsuarios.php" method="post">
        <div class="form-row">
            <label for="txtId">ID</label>
            <input type="text" id="txtId" name="txtId" placeholder="ID (para consultar/modificar/borrar)" value="<?php echo htmlspecialchars($id); ?>">
        </div>

        <div class="form-row">
            <label for="txtEmail">Email</label>
            <input type="text" id="txtEmail" name="txtEmail" placeholder="usuario@ejemplo.com" value="<?php echo htmlspecialchars($email); ?>">
        </div>

        <div class="form-row">
            <label for="txtContrasena">Contraseña</label>
            <input type="password" id="txtContrasena" name="txtContrasena" placeholder="Contraseña" value="<?php echo htmlspecialchars($contrasena); ?>">
        </div>

        <div class="form-row">
            <label for="txtRutaAvatar">Ruta Avatar</label>
            <input type="text" id="txtRutaAvatar" name="txtRutaAvatar" placeholder="/uploads/avatar.png o URL" value="<?php echo htmlspecialchars($ruta_avatar); ?>">
        </div>

        <div class="form-row">
            <label for="txtActivo">Activo</label>
            <input type="text" id="txtActivo" name="txtActivo" placeholder="1 o 0" value="<?php echo htmlspecialchars($activo); ?>">
        </div>

        <div class="buttons">
            <button type="submit" name="boton" value="Guardar" class="btn btn-success">Guardar</button>
            <button type="submit" name="boton" value="Consultar" class="btn btn-primary">Consultar</button>
            <button type="submit" name="boton" value="Modificar" class="btn btn-primary">Modificar</button>
            <button type="submit" name="boton" value="Borrar" class="btn btn-danger" id="btnBorrar">Borrar</button>
        </div>

        <p class="note">Rellena los campos según la acción: para Consultar/Modificar/Borrar indica el ID; para Guardar completa los demás campos.</p>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const form = document.querySelector('form[action="VistaUsuarios.php"]');
            const btnBorrar = document.getElementById('btnBorrar');
            const btnGuardar = form.querySelector('button[name="boton"][value="Guardar"]');
            const btnConsultar = form.querySelector('button[name="boton"][value="Consultar"]');
            const btnModificar = form.querySelector('button[name="boton"][value="Modificar"]');

            const idField = document.getElementById('txtId');
            const emailField = document.getElementById('txtEmail');
            const passField = document.getElementById('txtContrasena');

            function clearRequired(){
                [idField, emailField, passField].forEach(f => { if(f) f.removeAttribute('required'); });
            }

            if(btnGuardar){
                btnGuardar.addEventListener('click', function(){
                    clearRequired();
                    if(emailField) emailField.setAttribute('required','required');
                    if(passField) passField.setAttribute('required','required');
                });
            }

            if(btnModificar){
                btnModificar.addEventListener('click', function(){
                    clearRequired();
                    if(idField) idField.setAttribute('required','required');
                    if(emailField) emailField.setAttribute('required','required');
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
                    const ok = confirm('¿Confirma que desea borrar el usuario con ID ' + idField.value + '?');
                    if(!ok) ev.preventDefault();
                });
            }
        });
    </script>

    <h2>Lista de usuarios</h2>
    <div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Avatar</th>
                <th>Activo</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($arregloUsuarios as $usuario): ?>
            <tr>
                <td><?php echo htmlspecialchars($usuario->__get('id')); ?></td>
                <td><?php echo htmlspecialchars($usuario->__get('email')); ?></td>
                <td><?php echo htmlspecialchars($usuario->__get('ruta_avatar')); ?></td>
                <td><?php echo htmlspecialchars($usuario->__get('activo')); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div> <!-- .card table -->
    </div> <!-- .card form -->
    </div> <!-- .container -->
</body>
</html>
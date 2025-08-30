<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos Asiglnados</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <nav class="nav-extended indigo darken-4">
        <div class="container nav-wrapper">
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="<?= site_url('alumnos') ?>">Alumnos</a></li>
                <li><a href="<?= site_url('cursos') ?>">Cursos</a></li>
                <li><a href="<?= site_url('asignaciones') ?>">Asignaciones</a></li>
            </ul>
        </div>
    </nav>
   <div class="container">
         <h3>Asignar Alumnos</h3>
    <a class="btn waves-effect" href="<?= site_url('asignaciones/create') ?>">➕ Asignar</a>
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Alumno_ID</th>
            <th>Curso_ID</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($asignaciones as $detalle): ?>
        <tr>
            <td><?= $detallee['id'] ?></td>
            <td><?= $detalle['alumno_id'] ?></td>
            <td><?= $curso['curso_id'] ?></td>
            <td><i class="material-icons">list</i></td>
            <td><?= $curso['inactivo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a class="btn-small blue" href="<?= site_url('asignaciones/edit/' . $curso['curso']) ?>">✏️ Editar</a>
                <a class="btn-small red" href="<?= site_url('asignaciones/delete/' . $curso['curso']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
   </div>
    
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Lista de cursos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        </nav>


    <div class="container">
    <h4>
    <?php

use App\Models\CursoModel;
 echo $titulo ?></h4>
    <a class="btn waves-effect" href="<?= site_url('cursos/create') ?>">➕ Nuevo Curso</a>
    <table class="striped highlight responsive-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Inactivo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($cursos as $curso): ?>
        <tr>
            <td><?= $curso['curso'] ?></td>
            <td><?= $curso['nombre'] ?></td>
            <td><?= $curso['profesor'] ?></td>
            <td><i class="material-icons">list</i></td>
            <td><?= $curso['inactivo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a class="btn-small blue" href="<?= site_url('cursos/edit/' . $curso['curso']) ?>">✏️ Editar</a>
                <a class="btn-small red" href="<?= site_url('cursos/delete/' . $curso['curso']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>

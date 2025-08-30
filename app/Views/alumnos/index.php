<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Lista de Alumnos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Materialize CSS + Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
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
    </div> <!-- ← faltaba cerrar este div -->
  </nav>

  <div class="container">
    <h4><?= $titulo ?></h4>
    <a class="btn waves-effect" href="<?= site_url('alumnos/create') ?>">➕ Nuevo Alumno</a>

    <table class="striped highlight responsive-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Dirección</th>
          <th>Móvil</th>
          <th>Email</th>
          <th>Detalle</th>
          <th>Inactivo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($alumnos as $alumno): ?>
        <tr>
          <td><?= $alumno['alumno'] ?></td>
          <td><?= $alumno['nombre'] ?></td>
          <td><?= $alumno['apellido'] ?></td>
          <td><?= $alumno['direccion'] ?></td>
          <td><?= $alumno['movil'] ?></td>
          <td><?= $alumno['email'] ?></td>
          <td><i class="material-icons">list</i></td>
          <td><?= $alumno['inactivo'] ? 'Sí' : 'No' ?></td>
          <td>
            <a class="btn-small blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>">✏️ Editar</a>
            <a class="btn-small red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>


          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

</body>
</html>

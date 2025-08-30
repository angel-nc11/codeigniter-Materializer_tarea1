<h4><?= esc($titulo) ?></h4>

<table class="striped">
  <thead>
    <tr>
      <th>Alumno</th>
      <th>Acción</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($alumnos as $alumno): ?>
      <tr>
        <td><?= esc($alumno['nombre']) ?> <?= esc($alumno['apellido']) ?></td>
        <td>
          <a class="btn modal-trigger" href="#modalAsignar" onclick="abrirModal(<?= $alumno['alumno'] ?>, '<?= esc($alumno['nombre']) ?> <?= esc($alumno['apellido']) ?>')">Asignar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Modal -->
<div id="modalAsignar" class="modal">
  <div class="modal-content">
    <h5>Asignar curso a <span id="nombreAlumno"></span></h5>
    <form method="post" action="<?= base_url('asignaciones/store') ?>">
      <input type="hidden" name="alunno" id="alumnoId">
      <div class="input-field">
        <select name="curso" required>
          <option value="" disabled selected>Selecciona un curso</option>
          <?php foreach ($cursos as $curso): ?>
            <option value="<?= $curso['curso'] ?>"><?= esc($curso['nombre']) ?> - <?= esc($curso['profesor']) ?></option>
          <?php endforeach; ?>
        </select>
        <label>Curso</label>
      </div>
      <button type="submit" class="btn">Asignar</button>
    </form>
  </div>
  <div class="modal-footer">
    <a href="#!" class="modal-close btn-flat">Cancelar</a>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  M.Modal.init(document.querySelectorAll('.modal'));
  M.FormSelect.init(document.querySelectorAll('select'));
});

function abrirModal(id, nombre) {
  document.getElementById('alumnoId').value = id;
  document.getElementById('nombreAlumno').innerText = nombre;
  M.Modal.getInstance(document.getElementById('modalAsignar')).open();
}
</script>
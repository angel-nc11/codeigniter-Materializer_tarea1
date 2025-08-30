<?php

namespace App\Models;

use CodeIgniter\Model;

class AsignacionModel extends Model
{
    protected $table = 'detalle_alumnos_cursos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'alumno_id',
        'curso_id',
        'fecha_asignacion',
        'user',
        'inactivo'
    ];
}
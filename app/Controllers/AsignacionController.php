<?php

namespace App\Controllers;

use App\Models\AsignacionModel;
use CodeIgniter\Controller;
use App\Models\AlumnoModel;
use App\Models\CursoModel;

class AsignacionController extends Controller
{
    protected $asignacionModel;

    public function __construct()
    {
        $this->asignacionModel = new AsignacionModel();
    }

public function create()
{
    $alumnoModel = new AlumnoModel();
    $cursoModel = new CursoModel();

    $data['alumnos'] = $alumnoModel->findAll();
    $data['cursos'] = $cursoModel->findAll();
    $data['titulo'] = "Asignar curso a alumno";

    return view('asignaciones/create', $data);
}



    public function index()
    {
        $data['asignaciones'] = $this->asignacionModel->findAll();
        $data['titulo'] = "Listado de asignaciones"; 
        return view('asignaciones/index', $data);
    }


    public function store()
    {
        $datos = [
            'alumno_id'         => $this->request->getPost('alumno'),
            'curso_id'    => $this->request->getPost('curso'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'user'           => 'admin', 
            'inactivo'       => 0,
        ];
        $this->asignacionModel->save($datos);

        return redirect()->to('/asignaciones');
    }

    public function edit($id)
    {
        $data['asignacion'] = $this->asignacionModel->find($id);
        return view('asignaciones/edit', $data);
    }

    public function update($id)
    {
        $this->asignacionModel->update($id, [
            'alunno'      => $this->request->getPost('alunno_id'),
            'curso' => $this->request->getPost('curso_id'),
            'user'        => 'admin',
        ]);

        return redirect()->to('/asignaciones');
    }

    public function delete($id)
    {
        $this->asignacionModel->delete($id);
        return redirect()->to('/asignaciones');
    }
}
<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HorarioModel;
use App\Models\IncidenciaModel;

class IncidenciaController extends BaseController
{
    protected $incidenciaModel;
    protected $horarioModel;

    public function __construct()
    {
        $this->incidenciaModel = new IncidenciaModel();
        $this->horarioModel = new HorarioModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Incidencias',
            'horarios' => $this->horarioModel->findAll()
        ]);

        return view('incidencias/index', $data);
    }

    public function crear()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $rules = [
            'id_horario' => 'required|is_not_unique[horario.id_horario]',
            'descripcion' => 'required'
        ];

        $messages = [
            'id_horario' => [
                'required' => 'Debes seleccionar un horario',
                'is_not_unique' => 'El horario seleccionado no existe'
            ],
            'descripcion' => [
                'required' => 'La descripción es obligatoria'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'id_horario' => $this->request->getPost('id_horario'),
            'descripcion' => $this->request->getPost('descripcion'),
            'estado' => 0
        ];

        if ($this->incidenciaModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Incidencia creada correctamente'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error al crear la incidencia',
            'errors' => $this->incidenciaModel->errors()
        ]);
    }

    public function editar($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $incidencia = $this->incidenciaModel->find($id);

        if (!$incidencia) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Incidencia no encontrada'
            ]);
        }

        $rules = [
            'id_horario' => 'required|is_not_unique[horario.id_horario]',
            'descripcion' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'id_horario' => $this->request->getPost('id_horario'),
            'descripcion' => $this->request->getPost('descripcion')
        ];

        if ($this->incidenciaModel->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Incidencia actualizada correctamente'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error al actualizar la incidencia',
            'errors' => $this->incidenciaModel->errors()
        ]);
    }

    public function getIncidenciaById($id)
    {
        if ($this->request->isAJAX()) {
            $incidencia = $this->incidenciaModel->find($id);

            if ($incidencia) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $incidencia
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Incidencia no encontrada'
            ]);
        }

        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function getData()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $incidencias = $this->incidenciaModel->getAllIncidencias();
        $data = [];

        foreach ($incidencias as $incidencia) {
            $incidencia['acciones'] = $incidencia['id_incidencia'];
            $data[] = $incidencia;
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function cambiarEstado($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $incidencia = $this->incidenciaModel->find($id);

        if ($incidencia) {
            $nuevoEstado = $incidencia['estado'] == 1 ? 0 : 1;

            if ($this->incidenciaModel->update(
                $id,
                ['estado' => $nuevoEstado]
            )) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Estado actualizado correctamente'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error al cambiar el estado'
        ]);
    }
}

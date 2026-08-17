<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PerfilModel;

class PerfilController extends BaseController
{
    protected $perfilModel;

    public function __construct()
    {
        $this->perfilModel = new PerfilModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Usuarios',
        ]);

        return view('perfiles/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[perfil.nombre]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de perfil es obligatorio',
                    'is_unique' => 'Este nombre de perfil ya está registrado'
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
                'nombre' => $this->request->getPost('nombre'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->perfilModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Perfil creado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear Usuario',
                    'errors' => $this->perfilModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[perfil.nombre,id_perfil,' . $id . ']',
            ];



            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $data = [
                'nombre' => $this->request->getPost('nombre'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];


            if ($this->perfilModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Perfil actualizado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar Perfil',
                    'errors' => $this->perfilModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getPerfilById($id)
    {
        if ($this->request->isAJAX()) {
            $perfil = $this->perfilModel->find($id);

            if ($perfil) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $perfil
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Perfil no encontrado'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $perfiles = $this->perfilModel->getPerfilesAll();
            $data = [];

            foreach ($perfiles as $perfil) {
                $data[] = [
                    'id_perfil' => $perfil['id_perfil'],
                    'nombre' => $perfil['nombre'],
                    'estado' => $perfil['estado'],
                    'creado_el' => $perfil['creado_el'] ?? '',
                    'acciones' => $perfil['id_perfil']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $perfil = $this->perfilModel->find($id);

            if ($perfil) {
                $nuevoEstado = $perfil['estado'] == 1 ? 0 : 1;

                if ($this->perfilModel->update($id, ['estado' => $nuevoEstado])) {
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
        return $this->response->setJSON(['error' => 'Invalid request']);
    }
}

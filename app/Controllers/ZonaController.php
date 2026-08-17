<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ZonaModel;

class ZonaController extends BaseController
{
     protected $zonaModel;
     protected $categoriaModel;

    public function __construct()
    {
        $this->zonaModel = new ZonaModel();
        $this->categoriaModel = new CategoriaModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Zonas',
            'categorias' => $this->categoriaModel->getCategoriaActivo()
        ]);

        return view('zonas/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[zona.nombre]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de la zona es obligatorio',
                    'is_unique' => 'Este nombre de zona ya está registrado'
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

            if ($this->zonaModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Zona creada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear Zona',
                    'errors' => $this->zonaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[zona.nombre,id_zona,' . $id . ']',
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


            if ($this->zonaModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Zona actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar la zona',
                    'errors' => $this->zonaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getZonaById($id)
    {
        if ($this->request->isAJAX()) {
            $zona = $this->zonaModel->find($id);

            if ($zona) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $zona
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Zona no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $zonas = $this->zonaModel->getAllZona();
            $data = [];

            foreach ($zonas as $zona) {
                $data[] = [
                    'id_zona' => $zona['id_zona'],
                    'nombre' => $zona['nombre'],
                    'estado' => $zona['estado'],
                    'creado_el' => $zona['creado_el'] ?? '',
                    'acciones' => $zona['id_zona']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $zona = $this->zonaModel->find($id);

            if ($zona) {
                $nuevoEstado = $zona['estado'] == 1 ? 0 : 1;

                if ($this->zonaModel->update($id, ['estado' => $nuevoEstado])) {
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

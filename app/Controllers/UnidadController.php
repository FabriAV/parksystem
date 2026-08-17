<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UnidadModel;
use App\Models\CategoriaModel;

class UnidadController extends BaseController
{
    protected $categoriaModel;
    protected $unidadModel;
    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
        $this->unidadModel = new unidadModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Unidades',
            'tipo_categoria' => $this->categoriaModel->getCategoriaActivo()
        ]);

        return view('unidades/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'placa_vehiculo' => 'required|min_length[6]|max_length[7]|regex_match[/^[A-Z0-9]+$/]|is_unique[unidad.placa_vehiculo]',
                'id_categoria' => 'required|is_not_unique[categoria.id_categoria]'
            ];

            $messages = [
                'placa_vehiculo' => [
                    'required' => 'La placa del vehículo es obligatoria',
                    'min_length' => 'La placa debe tener al menos 6 caracteres',
                    'max_length' => 'La placa no debe tener más de 7 caracteres',
                    'is_unique' => 'Esta placa ya está registrada en el sistema',
                    'regex_match' => 'La placa solo debe contener letras y números (ej: ABC123)'
                ],
                'id_categoria' => [
                    'required' => 'Debes seleccionar una categoría de vehículo',
                    'is_not_unique' => 'La categoría seleccionada no existe'
                ],
            ];

            if (!$this->validate($rules, $messages)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $data = [
                'placa_vehiculo' => $this->request->getPost('placa_vehiculo'),
                'id_categoria' => $this->request->getPost('id_categoria'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->unidadModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Unidad creada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear unidad',
                    'errors' => $this->unidadModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'placa_vehiculo' => 'required|min_length[6]|max_length[7]|regex_match[/^[A-Z0-9]+$/]|is_unique[unidad.placa_vehiculo, id_unidad,' . $id . ']',
                'id_categoria' => 'required|is_not_unique[categoria.id_categoria]'
            ];

             $messages = [
                'placa_vehiculo' => [
                    'required' => 'La placa del vehículo es obligatoria',
                    'min_length' => 'La placa debe tener al menos 6 caracteres',
                    'max_length' => 'La placa no debe tener más de 7 caracteres',
                    'is_unique' => 'Esta placa ya está registrada en el sistema',
                    'regex_match' => 'La placa solo debe contener letras y números (ej: ABC123)'
                ],
                'id_categoria' => [
                    'required' => 'Debes seleccionar una categoría de vehículo',
                    'is_not_unique' => 'La categoría seleccionada no existe'
                ],
            ];
           

            if (!$this->validate($rules, $messages)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $this->validator->getErrors()
                ]);
            }

             $data = [
                'placa_vehiculo' => $this->request->getPost('placa_vehiculo'),
                'id_categoria' => $this->request->getPost('id_categoria'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->unidadModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Unidad actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar unidad',
                    'errors' => $this->unidadModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getUnidadById($id)
    {
        if ($this->request->isAJAX()) {
            $unidad = $this->unidadModel->find($id);

            if ($unidad) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $unidad
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Unidad no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $unidades = $this->unidadModel->getAllUnidad();
            $data = [];

            foreach ($unidades as $unidad) {
                $data[] = [
                    'id_unidad' => $unidad['id_unidad'],
                    'placa_vehiculo' => $unidad['placa_vehiculo'],
                    'categoria_nombre' => $unidad['categoria_nombre'],
                    'estado' => $unidad['estado'],
                    'creado_el' => $unidad['creado_el'] ?? '',
                    'acciones' => $unidad['id_categoria']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $unidad = $this->unidadModel->find($id);

            if ($unidad) {
                $nuevoEstado = $unidad['estado'] == 1 ? 0 : 1;

                if ($this->unidadModel->update($id, ['estado' => $nuevoEstado])) {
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

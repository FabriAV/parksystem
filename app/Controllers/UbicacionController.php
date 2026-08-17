<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ZonaModel;
use App\Models\UbicacionModel;
use App\Models\CategoriaModel;

class UbicacionController extends BaseController
{
    protected $categoriaModel;
    protected $ubicacionModel;
    protected $zonaModel;



    public function __construct()
    {
        $this->ubicacionModel = new UbicacionModel();
        $this->zonaModel = new ZonaModel();
        $this->categoriaModel = new CategoriaModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Ubicaciones',
            'categoria' => $this->categoriaModel->getCategoriaActivo(),
            'zona' => $this->zonaModel->getZonaActivas()
        ]);

        return view('ubicaciones/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'codigo' => 'required|is_unique[ubicacion.codigo]',
                'id_zona' => 'required|is_not_unique[zona.id_zona]',
                'id_categoria' => 'required|is_not_unique[categoria.id_categoria]'
            ];

            $messages = [
                'codigo' => [
                    'required' => 'El código es obligatorio',
                    'is_unique' => 'Este código ya está registrado'
                ],
                'id_zona' => [
                    'required' => 'Debes seleccionar una zona',
                    'is_not_unique' => 'La zona seleccionada no existe'
                ],
                'id_categoria' => [
                    'required' => 'Debes seleccionar una categoría',
                    'is_not_unique' => 'La categoría seleccionada no existe'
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
                'codigo' => $this->request->getPost('codigo'),
                'id_zona' => $this->request->getPost('id_zona'),
                'id_categoria' => $this->request->getPost('id_categoria'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->ubicacionModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Ubicacion creada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear ubicacion',
                    'errors' => $this->ubicacionModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'codigo' => 'required|is_unique[ubicacion.codigo,id_ubicacion,' . $id . ']',
                'id_zona' => 'required|is_not_unique[zona.id_zona]',
                'id_categoria' => 'required|is_not_unique[categoria.id_categoria]',

            ];

            $messages = [
                'codigo' => [
                    'required' => 'El código es obligatorio',
                    'is_unique' => 'Este código ya está registrado'
                ],
                'id_zona' => [
                    'required' => 'Debes seleccionar una zona',
                    'is_not_unique' => 'La zona seleccionada no existe'
                ],
                'id_categoria' => [
                    'required' => 'Debes seleccionar una categoría',
                    'is_not_unique' => 'La categoría seleccionada no existe'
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
                'codigo' => $this->request->getPost('codigo'),
                'id_zona' => $this->request->getPost('id_zona'),
                'id_categoria' => $this->request->getPost('id_categoria'),
                'estado' =>  $this->request->getPost('estado') ?? 1
            ];

            if ($this->ubicacionModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Ubicación actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar ubicacion',
                    'errors' => $this->ubicacionModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function getUbicacionByZona($zonaId)
    {
        if ($this->request->isAJAX()) {
            $ubicaciones = $this->ubicacionModel->getUbicacionByZona($zonaId);
            $data = [];

            foreach ($ubicaciones as $ubicacion) {
                $ubicacion['acciones'] = $ubicacion['id_ubicacion'];
                $data[] = $ubicacion;
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Solicitud inválida'
        ]);
    }
    public function getUbicacionById($id)
    {
        if ($this->request->isAJAX()) {
            $ubicacion = $this->ubicacionModel->find($id);

            if ($ubicacion) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $ubicacion
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Ubicación no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $ubicaciones = $this->ubicacionModel->getAllUbicacion();
            $data = [];

            foreach ($ubicaciones as $ubicacion) {
                $data[] = [
                    'codigo' => $ubicacion['codigo'],
                    'zona_nombre' => $ubicacion['zona_nombre'],
                    'categoria_nombre' => $ubicacion['categoria_nombre'],
                    'estado' => $ubicacion['estado'],
                    'creado_el' => $ubicacion['creado_el'] ?? '',
                    'acciones' => $ubicacion['id_ubicacion']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $ubicacion = $this->ubicacionModel->find($id);

            if ($ubicacion) {
                $nuevoEstado = $ubicacion['estado'] == 1 ? 0 : 1;

                if ($this->ubicacionModel->update($id, ['estado' => $nuevoEstado])) {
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

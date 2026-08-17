<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class CategoriaController extends BaseController
{
    protected $categoriaModel;
    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Categorías',
        ]);

        return view('categorias/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|min_length[3]|max_length[30]|is_unique[categoria.nombre]',
                'precio_parqueo' => 'required|decimal|greater_than[0]',
                'tolerancia_minutos' => 'required|integer|greater_than[0]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de categoría es obligatorio',
                    'min_length' => 'El nombre de categoría debe tener al menos 3 caracteres',
                    'max_length' => 'El nombre de categoría no debe tener más de 30 caracteres',
                    'is_unique' => 'Este nombre de categoria ya está registrado'
                ],
                'precio_parqueo' => [
                    'required' => 'El precio de parqueo es obligatorio',
                    'decimal' => 'El precio debe ser un número válido (ej: 10 o 10.50)',
                    'greater_than' => 'El precio debe ser mayor a 0'
                ],
                'tolerancia_minutos' => [
                    'required' => 'La tolerancia en minutos es obligatoria',
                    'integer' => 'La tolerancia debe ser un número entero',
                    'greater_than' => 'La tolerancia debe ser mayor a 0 minutos'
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
                'precio_parqueo' => $this->request->getPost('precio_parqueo'),
                'tolerancia_minutos' => $this->request->getPost('tolerancia_minutos'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->categoriaModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Categoria creada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear categoria',
                    'errors' => $this->categoriaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[categoria.nombre,id_categoria,' . $id . ']|min_length[3]|max_length[30]',
                'precio_parqueo' => 'required|decimal|greater_than[0]',
                'tolerancia_minutos' => 'required|integer|greater_than[0]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de categoría es obligatorio',
                    'min_length' => 'El nombre de categoría debe tener al menos 3 caracteres',
                    'max_length' => 'El nombre de categoría no debe tener más de 30 caracteres',
                    'is_unique' => 'Este nombre de categoria ya está registrado'
                ],
                'precio_parqueo' => [
                    'required' => 'El precio de parqueo es obligatorio',
                    'decimal' => 'El precio debe ser un número válido (ej: 10 o 10.50)',
                    'greater_than' => 'El precio debe ser mayor a 0'
                ],
                'tolerancia_minutos' => [
                    'required' => 'La tolerancia en minutos es obligatoria',
                    'integer' => 'La tolerancia debe ser un número entero',
                    'greater_than' => 'La tolerancia debe ser mayor a 0 minutos'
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
                'precio_parqueo' => $this->request->getPost('precio_parqueo'),
                'tolerancia_minutos' => $this->request->getPost('tolerancia_minutos'),
                'estado' =>  $this->request->getPost('estado') ?? 1
            ];

            if ($this->categoriaModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Categoría actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar categoría',
                    'errors' => $this->categoriaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getCategoriaById($id)
    {
        if ($this->request->isAJAX()) {
            $categoria = $this->categoriaModel->find($id);

            if ($categoria) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $categoria
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Categoría no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $categorias = $this->categoriaModel->getAllCategorias();
            $data = [];

            foreach ($categorias as $categoria) {
                $data[] = [
                    'id_categoria' => $categoria['id_categoria'],
                    'nombre' => $categoria['nombre'],
                    'precio_parqueo' => $categoria['precio_parqueo'],
                    'tolerancia_minutos' => $categoria['tolerancia_minutos'],
                    'estado' => $categoria['estado'],
                    'creado_el' => $categoria['creado_el'] ?? '',
                    'acciones' => $categoria['id_categoria']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $categoria = $this->categoriaModel->find($id);

            if ($categoria) {
                $nuevoEstado = $categoria['estado'] == 1 ? 0 : 1;

                if ($this->categoriaModel->update($id, ['estado' => $nuevoEstado])) {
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

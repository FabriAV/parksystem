<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MedioDePagoModel;

class MedioPagoController extends BaseController
{
    protected $medioPagoModel;

    public function __construct()
    {
        $this->medioPagoModel = new MedioDePagoModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Medios de Pago',
        ]);

        return view('medios-pago/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[perfil.nombre]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre del medio de pago es obligatorio',
                    'is_unique' => 'Este nombre del medio de pago ya está registrado'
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

            if ($this->medioPagoModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Medio de pago creado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear medio de pago',
                    'errors' => $this->medioPagoModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required|is_unique[medio_pago.nombre,id_medio_pago,' . $id . ']',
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


            if ($this->medioPagoModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Medio de Pago actualizado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar medio de pago',
                    'errors' => $this->medioPagoModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getMedioPagoById($id)
    {
        if ($this->request->isAJAX()) {
            $medioPago = $this->medioPagoModel->find($id);

            if ($medioPago) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $medioPago
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Medio de pago no encontrado'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $mediosPago = $this->medioPagoModel->getAllMediosDePago();
            $data = [];

            foreach ($mediosPago as $medioPago) {
                $data[] = [
                    'id_medio_pago' => $medioPago['id_medio_pago'],
                    'nombre' => $medioPago['nombre'],
                    'estado' => $medioPago['estado'],
                    'creado_el' => $medioPago['creado_el'] ?? '',
                    'acciones' => $medioPago['id_medio_pago']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $medio = $this->medioPagoModel->find($id);

            if ($medio) {
                $nuevoEstado = $medio['estado'] == 1 ? 0 : 1;

                if ($this->medioPagoModel->update($id, ['estado' => $nuevoEstado])) {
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

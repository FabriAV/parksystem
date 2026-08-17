<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PersonaModel;
use App\Models\TipoDocumentoModel;
use App\Models\TipoPersonaModel;

class PersonaController extends BaseController
{
    protected $personaModel;
    protected $tipoDocumentoModel;
    protected $tipoPersonaModel;



    public function __construct()
    {
        $this->personaModel = new PersonaModel();
        $this->tipoDocumentoModel = new TipoDocumentoModel();
        $this->tipoPersonaModel = new TipoPersonaModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Personas',
            'tipos_documento' => $this->tipoDocumentoModel->getTipoDocumentoActivo(),
            'tipos_persona' => $this->tipoPersonaModel->getTipoPersona()
        ]);

        return view('personas/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required',
                'apellidos' => 'required',
                'numero_documento' => 'required|is_unique[persona.numero_documento]|max_length[20]',
                'id_tipo_documento' => 'required|is_not_unique[tipo_documento.id_tipo_documento]',
                'id_tipo_persona' => 'required|is_not_unique[tipo_persona.id_tipo_persona]'

            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de persona es obligatorio',
                ],
                'apellidos' => [
                    'required' => 'Los apellidos de la persona son obligatorio',
                ],
                'numero_documento' => [
                    'required' => 'El numero de documento es obligatorio',
                    'is_unique' => 'Este numero de documento ya está registrado'
                ],
                'id_tipo_documento' => [
                    'required' => 'Debes seleccionar un tipo de documento',
                    'is_not_unique' => 'El tipo de documento seleccionada no existe'
                ],
                'id_tipo_persona' => [
                    'required' => 'Debes seleccionar un tipo de persona',
                    'is_not_unique' => 'El tipo de persona seleccionado no existe'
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
                'apellidos' => $this->request->getPost('apellidos'),
                'numero_documento' => $this->request->getPost('numero_documento'),
                'id_tipo_documento' => $this->request->getPost('id_tipo_documento'),
                'id_tipo_persona' => $this->request->getPost('id_tipo_persona'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->personaModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Persona creada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear Persona',
                    'errors' => $this->personaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'nombre' => 'required',
                'apellidos' => 'required',
                'numero_documento' => 'required|is_unique[persona.numero_documento,id_persona,' . $id . ']',
                'id_tipo_documento' => 'required|is_not_unique[tipo_documento.id_tipo_documento]',
                'id_tipo_persona' => 'required|is_not_unique[tipo_persona.id_tipo_persona]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre de la persona es obligatorio',
                ],
                'apellidos' => [
                    'required' => 'Los apellidos de la persona son obligatorio',
                ],
                'numero_documento' => [
                    'required' => 'El numero de documento es obligatorio',
                    'is_unique' => 'Este numero de documento ya está registrado'
                ],
                'id_tipo_documento' => [
                    'required' => 'Debes seleccionar un tipo de documento',
                    'is_not_unique' => 'El tipo de documento seleccionado no existe'
                ],
                'id_tipo_persona' => [
                    'required' => 'Debes seleccionar un tipo de persona',
                    'is_not_unique' => 'El tipo de persona seleccionado no existe'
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
                'apellidos' => $this->request->getPost('apellidos'),
                'numero_documento' => $this->request->getPost('numero_documento'),
                'id_tipo_documento' => $this->request->getPost('id_tipo_documento'),
                'id_tipo_persona' => $this->request->getPost('id_tipo_persona'),
                'estado' =>  $this->request->getPost('estado') ?? 1
            ];

            if ($this->personaModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Persona actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar Persona',
                    'errors' => $this->personaModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getPersonaById($id)
    {
        if ($this->request->isAJAX()) {
            $persona = $this->personaModel->find($id);

            if ($persona) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $persona
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Persona no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $personas = $this->personaModel->getAllPersonas();
            $data = [];

            foreach ($personas as $persona) {
                $data[] = [
                    'id_persona' => $persona['id_persona'],
                    'persona_nombre' => $persona ? trim(($persona['nombre'] ?? '') . ' ' . ($persona['apellidos'] ?? '')) : 'Sin nombre',
                    'numero_documento' => $persona['numero_documento'],
                    'tipo_documento' => $persona['tipo_documento'],
                    'tipo_persona' => $persona['tipo_persona'],
                    'estado' => $persona['estado'],
                    'creado_el' => $persona['creado_el'] ?? '',
                    'acciones' => $persona['id_persona']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $persona = $this->personaModel->find($id);

            if ($persona) {
                $nuevoEstado = $persona['estado'] == 1 ? 0 : 1;

                if ($this->personaModel->update($id, ['estado' => $nuevoEstado])) {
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

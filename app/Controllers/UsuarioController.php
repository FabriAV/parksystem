<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PerfilModel;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;

class UsuarioController extends BaseController
{
    protected $usuarioModel;
    protected $personaModel;
    protected $perfilModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->personaModel = new PersonaModel();
        $this->perfilModel = new PerfilModel();
    }


    public function index()
    {
        $data = $this->viewData([
            'title' => 'Gestión de Usuarios',
            'perfiles' => $this->perfilModel->getPerfilesActivos(),
            'personas' => $this->personaModel->getPersonasActivas()
        ]);

        return view('usuarios/index', $data);
    }


    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'username' => 'required|is_unique[usuario.username]',
                'password' => 'required|min_length[4]|max_length[6]',
                'id_persona' => 'required|is_not_unique[persona.id_persona]',
                'id_perfil' => 'required|is_not_unique[perfil.id_perfil]'
            ];

            $messages = [
                'username' => [
                    'required' => 'El nombre de usuario es obligatorio',
                    'is_unique' => 'Este nombre de usuario ya está registrado'
                ],
                'password' => [
                    'required' => 'La contraseña es obligatoria',
                    'min_length' => 'La contraseña debe tener al menos 4 caracteres',
                    'max_length' => 'La contraseña no puede tener más de 6 caracteres'
                ],
                'id_persona' => [
                    'required' => 'Debes seleccionar una persona',
                    'is_not_unique' => 'La persona seleccionada no existe'
                ],
                'id_perfil' => [
                    'required' => 'Debes seleccionar un perfil',
                    'is_not_unique' => 'El perfil seleccionado no existe'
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
                'username' => $this->request->getPost('username'),
                'contraseña' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'id_persona' => $this->request->getPost('id_persona'),
                'id_perfil' => $this->request->getPost('id_perfil'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            if ($this->usuarioModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Usuario creado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear Usuario',
                    'errors' => $this->usuarioModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'username' => 'required|is_unique[usuario.username,id_usuario,' . $id . ']',
                'id_persona' => 'required|is_not_unique[persona.id_persona]',
                'id_perfil' => 'required|is_not_unique[perfil.id_perfil]'
            ];

            $messages = [
                'username' => [
                    'required' => 'El nombre de usuario es obligatorio',
                    'is_unique' => 'Este nombre de usuario ya está registrado'
                ],
                'id_persona' => [
                    'required' => 'Debes seleccionar una persona',
                    'is_not_unique' => 'La persona seleccionada no existe'
                ],
                'id_perfil' => [
                    'required' => 'Debes seleccionar un perfil',
                    'is_not_unique' => 'El perfil seleccionado no existe'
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
                'username' => $this->request->getPost('username'),
                'id_persona' => $this->request->getPost('id_persona'),
                'id_perfil' => $this->request->getPost('id_perfil'),
                'estado' => $this->request->getPost('estado') ?? 1
            ];

            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $data['contraseña'] = password_hash($password, PASSWORD_DEFAULT);
            }

            if ($this->usuarioModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Usuario actualizado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar Usuario',
                    'errors' => $this->usuarioModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getUsuarioById($id)
    {
        if ($this->request->isAJAX()) {
            $usuario = $this->usuarioModel->find($id);

            if ($usuario) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $usuario
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }


    public function getData()
    {
        if ($this->request->isAJAX()) {
            $usuarios = $this->usuarioModel->getUsuariosConPerfil();
            $data = [];

            foreach ($usuarios as $usuario) {
                $persona = $this->personaModel->find($usuario['id_persona']);
                $data[] = [
                    'id_usuario' => $usuario['id_usuario'],
                    'username' => $usuario['username'],
                    'persona_nombre' => $persona ? trim(($persona['nombre'] ?? '') . ' ' . ($persona['apellidos'] ?? '')) : 'Sin nombre',
                    'perfil' => $usuario['perfil_nombre'] ?? 'Sin perfil',
                    'estado' => $usuario['estado'],
                    'creado_el' => $usuario['creado_el'] ?? '',
                    'acciones' => $usuario['id_usuario']
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function cambiarEstado($id)
    {
        if ($this->request->isAJAX()) {
            $usuario = $this->usuarioModel->find($id);

            if ($usuario) {
                $nuevoEstado = $usuario['estado'] == 1 ? 0 : 1;

                if ($this->usuarioModel->update($id, ['estado' => $nuevoEstado])) {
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

    /*     public function eliminar($id)
    {
        if ($this->request->isAJAX()) {
            if ($this->usuarioModel->delete($id)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Usuario eliminado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al eliminar usuario'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }
 */
}

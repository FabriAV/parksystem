<?php

namespace App\Controllers;

use App\Libraries\TurnstileVerifier;
use App\Models\PersonaModel;
use App\Models\UsuarioModel;

class LoginController extends BaseController
{
    protected $personaModel, $usuarioModel, $turnstileVerifier;

    public function __construct()
    {
        $this->personaModel = new PersonaModel();
        $this->usuarioModel = new UsuarioModel();
        $this->turnstileVerifier = new TurnstileVerifier();
    }

    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('login/login.php');
    }

    public function authenticate()
    {
        $rules = [
            'username' => [
                'label' => 'Usuario',
                'rules' => 'required',
                'errors' => [
                    'required' => 'El {field} es obligatorio'
                ]
            ],
            'password' => [
                'label' => 'Contraseña',
                'rules' => 'required',
                'errors' => [
                    'required' => 'La {field} es obligatoria'
                ]
            ],
            'cf-turnstile-response' => [
                'label' => 'Verificación',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Completa la verificación de seguridad'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $token = $this->request->getPost('cf-turnstile-response');

        $verificado = $this->turnstileVerifier->verificar(
            $token,
            $this->request->getIPAddress()
        );

        if (!$verificado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La verificación de seguridad no fue válida');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->usuarioModel
            ->where('username', $username)
            ->where('estado', 1)
            ->first();

        if (!$user || !password_verify($password, $user['contraseña'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Usuario o contraseña incorrectos');
        }

        $persona = $this->personaModel->find($user['id_persona']);

        $sessionData = [
            'id_usuario' => $user['id_usuario'],
            'username' => $user['username'],
            'id_perfil' => $user['id_perfil'],
            'id_persona' => $user['id_persona'],
            'nombre' => $persona ? $persona['nombre'] : '',
            'apellidos' => $persona ? $persona['apellidos'] : '',
            'isLoggedIn' => true
        ];

        session()->set($sessionData);

        $nombreCompleto = $persona ? $persona['nombre'] . ' ' . $persona['apellidos'] : $username;

        return redirect()->to('dashboard')
            ->with('success', 'Bienvenido ' . $nombreCompleto);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')
            ->with('success', 'Has cerrado sesión correctamente');
    }
}

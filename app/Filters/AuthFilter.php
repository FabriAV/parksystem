<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Verifica si el usuario está autenticado antes de acceder a cualquier ruta protegida
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar si el usuario está logueado
        if (!session()->get('isLoggedIn')) {
            // Guardar la URL a la que intentaba acceder
            session()->set('redirect_url', current_url());
            
            // Redirigir al login con mensaje de error
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión para acceder a esta página');
        }

        // Opcional: Verificar permisos específicos
        // if ($arguments && !in_array(session()->get('id_perfil'), $arguments)) {
        //     return redirect()->back()->with('error', 'No tienes permisos para acceder a esta página');
        // }
    }

    /**
     * No hacemos nada después de la petición
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacemos nada después
    }
}
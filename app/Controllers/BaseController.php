<?php

namespace App\Controllers;

use App\Models\PerfilModel;
use App\Models\PerfilmoduloModel;
use App\Models\PerfilSubmoduloModel;
use Config\Database;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $session;
    protected $db;
    protected $idPerfil;
    protected $commonViewData = [];
    protected $menuModulos = [];


    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->db = Database::connect();
        $this->session = service('session');
        $this->idPerfil = $this->session->get('id_perfil');

        $perfilNombre = null;
        if (!empty($this->idPerfil)) {
            $perfilModel = new PerfilModel();
            $perfilNombre = $perfilModel->getNombrePerfilById($this->idPerfil);
            $this->loadMenuModulos();
        }

        $this->commonViewData = [
            'user_name' => $this->session->get('nombre') ?? 'Usuario',
            'user_role' => $this->idPerfil ?? 'Usuario',
            'perfil_nombre' => $perfilNombre ?? 'Usuario',
            'menuModulos' => $this->menuModulos ?? []
        ];
    }

    protected function viewData(array $data = []): array
    {
        return array_merge($this->commonViewData, $data);
    }

    protected function loadMenuModulos()
    {
        if (!empty($this->idPerfil)) {
            $perfilModuloModel = new PerfilmoduloModel();
            $this->menuModulos = $perfilModuloModel->getModulosByPerfil($this->idPerfil);
            $perfilSubmoduloModel = new PerfilSubmoduloModel();
            $menuSubmodulos = $perfilSubmoduloModel->getSubmodulosByPerfil($this->idPerfil);


            foreach ($this->menuModulos as &$modulo) {
                $modulo['submodulos'] = [];

                foreach ($menuSubmodulos as $submodulo) {
                    if ($modulo['id_modulo'] == $submodulo['id_modulo']) {
                        $modulo['submodulos'][] = $submodulo;
                    }
                }
            }
            unset($modulo);
        }
    }

    protected function verificarPermisoModulo($idModulo)
    {
        if (!$this->idPerfil) {
            return false;
        }
        $moduloModel = new PerfilmoduloModel();
        return $moduloModel->tienePermisoModulo($this->idPerfil, $idModulo);
    }

    protected function verificarPermisoSubmodulo($idSubmodulo)
    {
        if (!$this->idPerfil) {
            return false;
        }
        $submoduloModel = new PerfilSubmoduloModel();
        return $submoduloModel->tienePermisoSubModulo($this->idPerfil, $idSubmodulo);
    }
}

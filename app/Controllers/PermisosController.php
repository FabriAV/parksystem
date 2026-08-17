<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PerfilModel;
use App\Models\PerfilmoduloModel;
use App\Models\PerfilSubmoduloModel;
use App\Models\SubmoduloModel;

class PermisosController extends BaseController
{
    protected $perfilModel;
    protected $submoduloModel;
    protected $perfilModuloModel;
    protected $perfilSubmoduloModel;

    public function __construct()
    {
        $this->perfilModel = new PerfilModel();
        $this->submoduloModel = new SubmoduloModel();
        $this->perfilModuloModel = new PerfilmoduloModel();
        $this->perfilSubmoduloModel = new PerfilSubmoduloModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Permisos',
            'perfiles' => $this->perfilModel->getPerfilesActivos()
        ]);

        return view('permisos/index', $data);
    }

    public function getPermisosByPerfil($idPerfil)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Solicitud inválida'
            ]);
        }

        $perfil = $this->perfilModel->find($idPerfil);

        if (!$perfil) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Perfil no encontrado'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'perfil' => $perfil,
            'modulos' => $this->perfilModuloModel->getAllModulosByPerfil($idPerfil),
            'submodulos' => $this->perfilSubmoduloModel->getAllSubmodulosByPerfil($idPerfil)
        ]);
    }

    public function cambiarEstadoSubmodulo($idPerfil, $idSubmodulo)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Solicitud inválida'
            ]);
        }

        $permiso = $this->perfilSubmoduloModel
            ->getPermisoByPerfilSubmodulo($idPerfil, $idSubmodulo);

        if (!$permiso) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Permiso de submódulo no encontrado'
            ]);
        }

        $nuevoEstado = $permiso['puede_ver'] == 1 ? 0 : 1;

        if (!$this->perfilSubmoduloModel->update(
            $permiso['id_perfil_submodulo'],
            ['puede_ver' => $nuevoEstado]
        )) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se pudo cambiar el permiso'
            ]);
        }

        $submodulo = $this->submoduloModel->find($idSubmodulo);

        if (!$submodulo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Submódulo no encontrado'
            ]);
        }

        $permisoModulo = $this->perfilModuloModel
            ->getPermisoByPerfilModulo($idPerfil, $submodulo['id_modulo']);

        if (!$permisoModulo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Permiso de módulo no encontrado'
            ]);
        }

        $haySubmodulosVisibles = $this->perfilSubmoduloModel
            ->existeSubmoduloVisibleEnModulo($idPerfil, $submodulo['id_modulo']);

        $this->perfilModuloModel->update(
            $permisoModulo['id_perfil_modulo'],
            ['puede_ver' => $haySubmodulosVisibles ? 1 : 0]
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Permiso actualizado correctamente',
            'puede_ver' => $nuevoEstado
        ]);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuario';
    protected $primaryKey       = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'contraseña',
        'estado',
        'id_persona',
        'id_perfil',
        'creado_el',
        'actualizado_el'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'creado_el';
    protected $updatedField  = 'actualizado_el';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getUsuariosConPerfil()
    {
        return $this->select('usuario.*, perfil.nombre as perfil_nombre')
            ->join('perfil', 'perfil.id_perfil = usuario.id_perfil', 'left')
            ->orderBy('usuario.username', 'ASC')
            ->findAll();
    }

    public function getUsuariosActivos()
    {
        return $this
            ->select([
                'usuario.id_usuario',
                'usuario.username',
                'persona.nombre',
                'persona.apellidos'
            ])
            ->join('persona', 'persona.id_persona = usuario.id_persona', 'left')
            ->where('usuario.estado', 1)
            ->orderBy('persona.nombre', 'ASC')
            ->orderBy('persona.apellidos', 'ASC')
            ->findAll();
    }
}

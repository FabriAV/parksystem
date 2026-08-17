<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonaModel extends Model
{
    protected $table            = 'persona';
    protected $primaryKey       = 'id_persona';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'nombre',
        'apellidos',
        'numero_documento',
        'id_tipo_documento',
        'id_tipo_persona',
        'estado',
        'creado_el',
        'actualizado_el'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = true;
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


    public function getAllPersonas()
    {
        return $this
            ->select([
                'persona.*',
                'persona.id_persona',
                'persona.nombre',
                'persona.apellidos',
                'tipo_persona.nombre as tipo_persona',
                'tipo_documento.nombre as tipo_documento',
                'persona.estado',
                'persona.creado_el',
                "CONCAT(persona.nombre, ' ', persona.apellidos) as nombre_completo"
            ])
            ->join('tipo_documento', "tipo_documento.id_tipo_documento = persona.id_tipo_documento", 'lef')
            ->join('tipo_persona', "tipo_persona.id_tipo_persona = persona.id_tipo_persona", 'lef')
            ->orderBy('persona.nombre', 'ASC')
            ->findAll();
    }

    public function getPersonasActivas()
    {
        return $this
            ->select([
                'persona.*',
                'persona.id_persona',
                'persona.nombre',
                'persona.apellidos',
                'tipo_persona.nombre as tipo_persona',
                'tipo_documento.nombre as tipo_documento',
                'persona.estado',
                'persona.creado_el',
                "CONCAT(persona.nombre, ' ', persona.apellidos) as nombre_completo"
            ])
            ->where('persona.estado', 1)
            ->join('tipo_documento', "tipo_documento.id_tipo_documento = persona.id_tipo_documento", 'lef')
            ->join('tipo_persona', "tipo_persona.id_tipo_persona = persona.id_tipo_persona", 'lef')
            ->orderBy('persona.nombre', 'ASC')
            ->findAll();
    }
}

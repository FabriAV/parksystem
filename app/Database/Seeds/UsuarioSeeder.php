<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'       => 'admin',
            'contraseña'     => password_hash('123', PASSWORD_DEFAULT),
            'estado'         => 1,
            'id_persona'     => 1,
            'id_perfil'      => 1,
            'creado_el'      => date('Y-m-d H:i:s'),
            'actualizado_el' => date('Y-m-d H:i:s'),
        ];

        $this->db->table('usuario')->insert($data);
    }
}